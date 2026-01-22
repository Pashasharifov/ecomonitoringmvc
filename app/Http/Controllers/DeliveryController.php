<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\Utilizer;
use App\Models\Order;
use App\Models\WasteType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DeliveryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Delivery::with(['utilizer', 'order', 'wasteTypes']);

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('utilizer', function($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                })
                    ->orWhereHas('order', function($q) use ($search) {
                        $q->where('id', 'LIKE', "%{$search}%");
                    })
                    ->orWhere('special_case_note', 'LIKE', "%{$search}%")
                    ->orWhere('id', 'LIKE', "%{$search}%");
            });
        }

        // Filter by status if provided
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $deliveries = $query->latest()->paginate(15);
        return view('deliveries.list', compact('deliveries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $utilizers = Utilizer::all();
        $wasteTypes = WasteType::all();
        $orders = Order::whereDoesntHave('delivery')->get(); // Only orders without delivery

        return view('deliveries.create', compact('utilizers', 'wasteTypes', 'orders'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'nullable|exists:orders,id',
            'utilizer_id' => 'nullable|exists:utilizers,id',
            'status' => 'required|in:pending,collected,delivered',
            'special_case' => 'boolean',
            'special_case_date' => 'nullable|date',
            'special_case_type' => 'nullable|string|max:255',
            'special_case_note' => 'nullable|string|max:255',
            'collected_at' => 'nullable|date',
            'delivered_at' => 'nullable|date',
            'waste_types' => 'nullable|array',
            'waste_types.*.id' => 'required|exists:waste_types,id',
            'waste_types.*.quantity' => 'required|numeric|min:0',
            'waste_types.*.unit' => 'required|string|max:50',
        ]);

        Log::info(json_encode($validated));

        DB::beginTransaction();
        try {
            $delivery = Delivery::create([
                'order_id' => $validated['order_id'] ?? null,
                'utilizer_id' => $validated['utilizer_id'] ?? null,
                'status' => $validated['status'],
                'special_case' => $request->boolean('special_case'),
                'special_case_date' => $validated['special_case_date'] ?? null,
                'special_case_type' => $validated['special_case_type'] ?? null,
                'special_case_note' => $validated['special_case_note'] ?? null,
                'collected_at' => $validated['collected_at'] ?? null,
                'delivered_at' => $validated['delivered_at'] ?? null,
            ]);

            // Attach waste types with pivot data
            if (!empty($validated['waste_types'])) {
                foreach ($validated['waste_types'] as $wasteType) {
                    $delivery->wasteTypes()->attach($wasteType['id'], [
                        'quantity' => $wasteType['quantity'],
                        'unit' => $wasteType['unit'],
                    ]);
                }
            }

            DB::commit();

            return redirect()
                ->route('deliveries.index')
                ->with('success', 'Çatdırılma uğurla yaradıldı!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::info($e->getMessage());
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Xəta baş verdi: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Delivery $delivery)
    {
        $delivery->load(['utilizer', 'order', 'wasteTypes']);

        return view('deliveries.info', compact('delivery'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Delivery $delivery)
    {
        $delivery->load('wasteTypes');
        $utilizers = Utilizer::all();
        $wasteTypes = WasteType::all();
        $orders = Order::whereDoesntHave('delivery')
            ->orWhere('id', $delivery->order_id)
            ->get();

        return view('deliveries.edit', compact('delivery', 'utilizers', 'wasteTypes', 'orders'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Delivery $delivery)
    {
        $validated = $request->validate([
            'order_id' => 'nullable|exists:orders,id',
            'utilizer_id' => 'nullable|exists:utilizers,id',
            'status' => 'required|in:pending,collected,delivered',
            'special_case' => 'boolean',
            'special_case_date' => 'nullable|date',
            'special_case_type' => 'nullable|string|max:255',
            'special_case_note' => 'nullable|string|max:255',
            'collected_at' => 'nullable|date',
            'delivered_at' => 'nullable|date',
            'waste_types' => 'nullable|array',
            'waste_types.*.id' => 'required|exists:waste_types,id',
            'waste_types.*.quantity' => 'required|numeric|min:0',
            'waste_types.*.unit' => 'required|string|max:50',
        ]);

        DB::beginTransaction();
        try {
            $delivery->update([
                'order_id' => $validated['order_id'] ?? null,
                'utilizer_id' => $validated['utilizer_id'] ?? null,
                'status' => $validated['status'],
                'special_case' => $request->boolean('special_case'),
                'special_case_date' => $validated['special_case_date'] ?? null,
                'special_case_type' => $validated['special_case_type'] ?? null,
                'special_case_note' => $validated['special_case_note'] ?? null,
                'collected_at' => $validated['collected_at'] ?? null,
                'delivered_at' => $validated['delivered_at'] ?? null,
            ]);

            // Sync waste types with new pivot data
            $syncData = [];
            if (!empty($validated['waste_types'])) {
                foreach ($validated['waste_types'] as $wasteType) {
                    $syncData[$wasteType['id']] = [
                        'quantity' => $wasteType['quantity'],
                        'unit' => $wasteType['unit'],
                    ];
                }
            }
            $delivery->wasteTypes()->sync($syncData);

            DB::commit();

            return redirect()
                ->route('deliveries.index')
                ->with('success', 'Çatdırılma uğurla yeniləndi!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Xəta baş verdi: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Delivery $delivery)
    {
        try {
            $delivery->wasteTypes()->detach();
            $delivery->delete();

            return redirect()
                ->route('deliveries.index')
                ->with('success', 'Çatdırılma uğurla silindi!');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Xəta baş verdi: ' . $e->getMessage());
        }
    }

    /**
     * Update delivery status
     */
    public function updateStatus(Request $request, Delivery $delivery)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,collected,delivered',
        ]);

        try {
            $updateData = ['status' => $validated['status']];

            // Automatically set timestamps based on status
            if ($validated['status'] === 'collected' && !$delivery->collected_at) {
                $updateData['collected_at'] = now();
            }
            if ($validated['status'] === 'delivered' && !$delivery->delivered_at) {
                $updateData['delivered_at'] = now();
            }

            $delivery->update($updateData);

            return redirect()
                ->back()
                ->with('success', 'Status uğurla yeniləndi!');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Xəta baş verdi: ' . $e->getMessage());
        }
    }
}
