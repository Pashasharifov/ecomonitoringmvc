<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Action;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\Utilizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DeliveryController extends Controller
{
    /**
     * Start delivery from order (Accept order and create delivery)
     */
    public function startFromOrder(Request $request, Order $order)
    {
        $validated = $request->validate([
            'waste_types' => 'required|array|min:1',
            'waste_types.*.waste_type_id' => 'required|exists:waste_types,id',
            'waste_types.*.quantity' => 'required|numeric|min:0',
            'waste_types.*.unit' => 'required|string',
            'note' => 'nullable|string|max:500',
        ]);
        if (Delivery::where('order_id', $order->id)->count())
            return response()->json([
                'success' => false,
                'message' => 'Bu əmr təhvil alınıb artıq',
                'error' => 'Delivery already exists for this order'
            ], 409);
        if ($order->car->user->id !== auth()->id())
            return response()->json([
                'success' => false,
                'message' => 'Bu sifarişi yalnız təyin edilmiş sürücü qəbul edə bilər',
                'error' => 'Unauthorized driver'
            ], 403);
        try {
            DB::beginTransaction();

            $delivery = Delivery::create([
                'order_id' => $order->id,
                'utilizer_id' => $order->utilizer->id,
                'status' => 'collected',
                'special_case_note' => $validated['note'] ?? null,
                'collected_at' => now()
            ]);

            foreach ($validated['waste_types'] as $wasteType) {
                $delivery->wasteTypes()->attach($wasteType['waste_type_id'], [
                    'quantity' => $wasteType['quantity'],
                    'unit' => $wasteType['unit'],
                ]);
            }

            Action::create([
                'car_id' => $order->car->id,
                'start_datetime' => now(),
                'start_latitude' => $order->organization->latitude,
                'start_longitude' => $order->organization->longitude,
                'end_datetime' => null,
                'end_latitude' => null,
                'end_longitude' => null,
                'current_latitude' => $order->organization->latitude,
                'current_longitude' => $order->organization->longitude,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);

            DB::commit();

            $delivery->load(['utilizer', 'wasteTypes', 'order.organization']);

            return response()->json([
                'success' => true,
                'message' => 'Delivery started successfully',
                'data' => [
                    'delivery_id' => $delivery->id,
                    'order_id' => $delivery->order_id,
                    'status' => $delivery->status,
                    'organization' => [
                        'id' => $delivery->order->organization->id,
                        'name' => $delivery->order->organization->name,
                    ],
                    'car' => [
                        'id' => $delivery->order->car->id,
                        'dqn' => $delivery->order->car->dqn,
                    ],
                    'utilizer' => [
                        'id' => $delivery->utilizer->id,
                        'name' => $delivery->utilizer->name,
                    ],
                    'waste_types' => $delivery->wasteTypes->map(function ($wasteType) {
                        return [
                            'id' => $wasteType->id,
                            'name' => $wasteType->name,
                            'quantity' => $wasteType->pivot->quantity,
                            'unit' => $wasteType->pivot->unit,
                        ];
                    }),
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to start delivery',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function stopFromOrder(Request $request, Order $order)
    {
        $validated = $request->validate([
            'waste_types' => 'required|array|min:1',
            'waste_types.*.waste_type_id' => 'required|exists:waste_types,id',
            'waste_types.*.quantity' => 'required|numeric|min:0',
            'waste_types.*.unit' => 'required|string',
            'note' => 'nullable|string|max:500',
            'utilizer_id' => 'required|exists:utilizers,id',
        ]);

        try {
            DB::beginTransaction();
            $delivery = Delivery::where('order_id', $order->id)
                ->where('status', 'collected')
                ->orderBy('id', 'desc')
                ->first();

            if (!$delivery) {
                return response()->json([
                    'success' => false,
                    'message' => 'No active delivery found for this order'
                ], 404);
            }
            $delivery->update([
                'status' => 'delivered',
                'delivered_at' => now(),
                'utilizer_id' => $validated['utilizer_id'],
                'note' => $validated['note'] ?? $delivery->note,
            ]);
            $delivery->wasteTypes()->detach();

            foreach ($validated['waste_types'] as $wasteType) {
                $delivery->wasteTypes()->attach($wasteType['waste_type_id'], [
                    'quantity' => $wasteType['quantity'],
                    'unit' => $wasteType['unit'],
                ]);
            }
            $action = Action::where('car_id', $order->car->id)
                ->whereNull('end_datetime')
                ->orderBy('id', 'desc')
                ->first();
            if ($action) {
                $utilizer = Utilizer::find($validated['utilizer_id']);

                $action->update([
                    'end_datetime' => now(),
                    'end_latitude' => $validated['latitude'] ?? $utilizer->latitude,
                    'end_longitude' => $validated['longitude'] ?? $utilizer->longitude,
                    'current_latitude' => $validated['latitude'] ?? $utilizer->latitude,
                    'current_longitude' => $validated['longitude'] ?? $utilizer->longitude,
                ]);
            }
            DB::commit();

            $delivery->load(['utilizer', 'wasteTypes', 'order.organization']);
            return response()->json([
                'success' => true,
                'message' => 'Delivery completed successfully',
                'data' => [
                    'delivery_id' => $delivery->id,
                    'order_id' => $delivery->order_id,
                    'status' => $delivery->status,
                    'organization' => [
                        'id' => $delivery->order->organization->id,
                        'name' => $delivery->order->organization->name,
                    ],
                    'utilizer' => [
                        'id' => $delivery->utilizer->id,
                        'name' => $delivery->utilizer->name,
                    ],
                    'waste_types' => $delivery->wasteTypes->map(function ($wasteType) {
                        return [
                            'id' => $wasteType->id,
                            'name' => $wasteType->name,
                            'quantity' => $wasteType->pivot->quantity,
                            'unit' => $wasteType->pivot->unit,
                        ];
                    }),
                    'note' => $delivery->note,
                    'collected_at' => $delivery->collected_at->format('Y-m-d H:i:s'),
                    'delivered_at' => $delivery->delivered_at->format('Y-m-d H:i:s'),
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to complete delivery',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function updateCurrentLocation(Request $request, Order $order)
    {
        $validated = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);


        $delivery = Delivery::where('order_id', $order->id)
            ->where('status', 'collected')
            ->first();

        if (!$delivery) {
            return response()->json([
                'success' => false,
                'message' => 'Təhvil alınmayıb və ya təhvil verilib'
            ], 404);
        }

        if ($order->car->user->id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Səlahiyyət yoxdur'
            ], 403);
        }

        $action = Action::where('car_id', $order->car->id)
            ->whereNull('end_datetime')
            ->orderBy('id', 'desc')
            ->first();

        if ($action) {
            $action->update([
                'current_latitude' => $validated['latitude'],
                'current_longitude' => $validated['longitude'],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Cari koordinatlar yeniləndi',
                'data' => [
                    'current_latitude' => $action->current_latitude,
                    'current_longitude' => $action->current_longitude,
                    'updated_at' => $action->updated_at->format('Y-m-d H:i:s'),
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Aktiv action tapılmadı'
        ], 404);
    }
}
