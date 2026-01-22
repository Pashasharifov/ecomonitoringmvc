<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class MobileController extends Controller
{
    public function dashboard()
    {
        $user = auth()->guard('api')->user();

        // Load relations
        $user->load([
            'cars',
            'company',
            'orders.wasteTypes',
            'orders.organization'
        ]);

        return response()->json([
            'success' => true,
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'fin_code' => $user->fin_code,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'father_name' => $user->father_name,
                ],
                'cars' => $user->cars->map(function ($car) {
                    return [
                        'id' => $car->id,
                        'marka' => $car->marka,
                        'model' => $car->model,
                        'dqn' => $car->dqn,
                        'license_file' => $car->license_file ? url('storage/' . $car->license_file) : null,
                    ];
                }),
                'orders' => $user->orders->map(function ($order) {
                    return [
                        'id' => $order->id,
                        'organization_name' => $order->organization->name ?? 'N/A',
                        'waste_types' => $order->wasteTypes->map(function ($wasteType) {
                            return [
                                'name' => $wasteType->name,
                                'quantity' => $wasteType->pivot->quantity,
                                'unit' => $wasteType->pivot->unit,
                            ];
                        }),
                    ];
                }),
            ]
        ]);
    }
    public function showOrder(Order $order)
    {
        $order->load([
            'organization',
            'wasteTypes',
            'specialCaseUser'
        ]);
        return response()->json([
            'success' => true,
            'data' => [
                'order_id' => $order->id,
                'organization' => [
                    'id' => $order->organization->id,
                    'name' => $order->organization->name,
                    'address' => $order->organization->address,
                    'latitude' => $order->organization->latitude,
                    'longitude' => $order->organization->longitude,
                    'contact_name' => $order->organization->contact_full_name,
                    'contact_position' => $order->organization->contact_position,
                    'contact_phone' => $order->organization->contact_phone,
                    'contact_email' => $order->organization->contact_email,
                ],
                'waste_types' => $order->wasteTypes->map(function($wasteType) {
                    return [
                        'id' => $wasteType->id,
                        'name' => $wasteType->name,
                        'quantity' => $wasteType->pivot->quantity,
                        'unit' => $wasteType->pivot->unit,
                    ];
                }),
                'driver' => $order->specialCaseUser ? [
                    'id' => $order->specialCaseUser->id,
                    'full_name' => $order->specialCaseUser->first_name . ' ' . $order->specialCaseUser->last_name,
                    'fin_code' => $order->specialCaseUser->fin_code,
                ] : null,
                'note' => $order->note,
                'created_at' => $order->created_at->format('Y-m-d H:i:s'),
            ]
        ]);
    }
}
