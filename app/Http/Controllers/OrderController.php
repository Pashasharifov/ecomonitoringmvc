<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Organization;
use App\Models\User;
use App\Models\Utilizer;
use App\Models\WasteType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['organization', 'utilizer', 'car', 'wasteTypes']);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('id', 'LIKE', "%{$search}%")
                    ->orWhere('special_case_note', 'LIKE', "%{$search}%")
                    ->orWhereHas('organization', function($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('utilizer', function($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    });
            });
        }

        $orders = $query->latest()->paginate(15);

        return view('orders.list', compact('orders'));
    }
    public function create()
    {
        $organizations = Organization::all();
        $cars = Car::all();
        $utilizers = Utilizer::all();
        $wasteTypes = WasteType::all();

        return view('orders.create', compact('organizations', 'utilizers', 'cars', 'wasteTypes'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'utilizer_id' => 'required|exists:utilizers,id',
            'car_id' => 'required|exists:cars,id',
            'special_case' => 'boolean',
            'special_case_date' => 'nullable|date',
            'special_case_type' => 'nullable|string|max:255',
            'special_case_note' => 'nullable|string|max:255',
            'waste_types' => 'nullable|array',
            'waste_types.*.id' => 'exists:waste_types,id',
            'waste_types.*.quantity' => 'required_with:waste_types|numeric|min:0',
            'waste_types.*.unit' => 'required_with:waste_types|string|max:50',
        ]);

        DB::beginTransaction();
        try {
            $order = Order::create([
                'organization_id' => $validated['organization_id'],
                'utilizer_id' => $validated['utilizer_id'],
                'car_id' => $validated['car_id'],
                'special_case' => $request->has('special_case'),
                'special_case_date' => $validated['special_case_date'] ?? null,
                'special_case_type' => $validated['special_case_type'] ?? null,
                'special_case_note' => $validated['special_case_note'] ?? null,
            ]);

            Notification::create([
                'type' => 'order',
                'user_id' => $order->car->user_id,
                'description' => 'Sifariş yaradıldı',
                'read' => false,
            ]);

            if (!empty($validated['waste_types'])) {
                foreach ($validated['waste_types'] as $wasteType) {
                    $order->wasteTypes()->attach($wasteType['id'], [
                        'quantity' => $wasteType['quantity'],
                        'unit' => $wasteType['unit'],
                    ]);
                }
            }

            DB::commit();

            return redirect()
                ->route('orders.index')
                ->with('success', 'Sifariş uğurla yaradıldı!');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Xəta baş verdi: ' . $e->getMessage());
        }
    }

    public function show(Order $order)
    {
        $order->load(['organization', 'utilizer', 'car', 'wasteTypes']);

        return view('orders.info', compact('order'));
    }

    public function edit(Order $order)
    {
        $organizations = Organization::all();
        $utilizers = Utilizer::all();
        $cars = Car::all();
        $wasteTypes = WasteType::all();
        $order->load('wasteTypes');

        return view('orders.edit', compact('order', 'organizations', 'utilizers', 'cars', 'wasteTypes'));
    }
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'utilizer_id' => 'required|exists:utilizers,id',
            'car_id' => 'required|exists:cars,id',
            'special_case' => 'boolean',
            'special_case_date' => 'nullable|date',
            'special_case_type' => 'nullable|string|max:255',
            'special_case_note' => 'nullable|string|max:255',
            'waste_types' => 'nullable|array',
            'waste_types.*.id' => 'exists:waste_types,id',
            'waste_types.*.quantity' => 'required_with:waste_types|numeric|min:0',
            'waste_types.*.unit' => 'required_with:waste_types|string|max:50',
        ]);

        DB::beginTransaction();
        try {
            $oldCarId = $order->car_id;
            $order->update([
                'organization_id' => $validated['organization_id'],
                'utilizer_id' => $validated['utilizer_id'],
                'car_id' => $validated['car_id'],
                'special_case' => $request->has('special_case'),
                'special_case_date' => $validated['special_case_date'] ?? null,
                'special_case_type' => $validated['special_case_type'] ?? null,
                'special_case_note' => $validated['special_case_note'] ?? null,
            ]);
            if ($oldCarId != $order->car_id) {
                Notification::create([
                    'type' => 'order',
                    'user_id' => $order->car->user_id,
                    'description' => 'Sizə yeni sifariş təyin edildi',
                    'read' => false,
                ]);
            }

            $order->wasteTypes()->detach();

            if (!empty($validated['waste_types'])) {
                foreach ($validated['waste_types'] as $wasteType) {
                    $order->wasteTypes()->attach($wasteType['id'], [
                        'quantity' => $wasteType['quantity'],
                        'unit' => $wasteType['unit'],
                    ]);
                }
            }

            DB::commit();

            return redirect()
                ->route('orders.index')
                ->with('success', 'Sifariş uğurla yeniləndi!');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Xəta baş verdi: ' . $e->getMessage());
        }
    }
    public function destroy(Order $order)
    {
        try {
            $order->wasteTypes()->detach();
            $order->delete();

            return redirect()
                ->route('orders.index')
                ->with('success', 'Sifariş uğurla silindi!');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Xəta baş verdi: ' . $e->getMessage());
        }
    }
}
