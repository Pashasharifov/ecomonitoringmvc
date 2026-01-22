<?php

namespace App\Http\Controllers;

use App\Models\Action;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ActionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Action::with('car');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('car', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $actions = $query->orderBy('start_datetime', 'desc')->paginate(15);

        return view('actions.list', compact('actions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cars = Car::all();
        return view('actions.create', compact('cars'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'car_id' => 'required|exists:cars,id',
            'start_datetime' => 'required|date',
            'start_latitude' => 'nullable|numeric|between:-90,90',
            'start_longitude' => 'nullable|numeric|between:-180,180',
            'end_datetime' => 'nullable|date|after:start_datetime',
            'end_latitude' => 'nullable|numeric|between:-90,90',
            'end_longitude' => 'nullable|numeric|between:-180,180',
            'current_latitude' => 'nullable|numeric|between:-90,90',
            'current_longitude' => 'nullable|numeric|between:-180,180',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->all();
        $data['ip_address'] = $request->ip();
        $data['user_agent'] = $request->userAgent();

        Action::create($data);

        return redirect()->route('actions.index')
            ->with('success', 'Action uğurla yaradıldı!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Action $action)
    {
        $action->load('car');
        return view('actions.info', compact('action'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Action $action)
    {
        $cars = Car::all();
        return view('actions.edit', compact('action', 'cars'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Action $action)
    {
        $validator = Validator::make($request->all(), [
            'car_id' => 'required|exists:cars,id',
            'start_datetime' => 'required|date',
            'start_latitude' => 'nullable|numeric|between:-90,90',
            'start_longitude' => 'nullable|numeric|between:-180,180',
            'end_datetime' => 'nullable|date|after:start_datetime',
            'end_latitude' => 'nullable|numeric|between:-90,90',
            'end_longitude' => 'nullable|numeric|between:-180,180',
            'current_latitude' => 'nullable|numeric|between:-90,90',
            'current_longitude' => 'nullable|numeric|between:-180,180',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $action->update($request->all());

        return redirect()->route('actions.index')
            ->with('success', 'Action uğurla yeniləndi!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Action $action)
    {
        $action->delete();

        return redirect()->route('actions.index')
            ->with('success', 'Action uğurla silindi!');
    }

    /**
     * Update current location of the action.
     */
    public function updateLocation(Request $request, Action $action)
    {
        $validator = Validator::make($request->all(), [
            'current_latitude' => 'required|numeric|between:-90,90',
            'current_longitude' => 'required|numeric|between:-180,180',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $action->update([
            'current_latitude' => $request->current_latitude,
            'current_longitude' => $request->current_longitude,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Lokasiya uğurla yeniləndi!',
            'data' => $action
        ]);
    }

    /**
     * End the action.
     */
    public function endAction(Request $request, Action $action)
    {
        $validator = Validator::make($request->all(), [
            'end_latitude' => 'required|numeric|between:-90,90',
            'end_longitude' => 'required|numeric|between:-180,180',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $action->update([
            'end_datetime' => now(),
            'end_latitude' => $request->end_latitude,
            'end_longitude' => $request->end_longitude,
        ]);

        return redirect()->route('actions.show', $action)
            ->with('success', 'Action uğurla başa çatdırıldı!');
    }
}
