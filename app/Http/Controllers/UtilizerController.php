<?php

namespace App\Http\Controllers;

use App\Models\Utilizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UtilizerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Utilizer::query();

        // Axtarış
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('contact_full_name', 'like', "%{$search}%")
                    ->orWhere('contact_phone', 'like', "%{$search}%")
                    ->orWhere('contact_email', 'like', "%{$search}%");
            });
        }

        $utilizers = $query->latest()->paginate(15);
        return view('utilizers.list', compact('utilizers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('utilizers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'contact_full_name' => 'required|string|max:255',
            'contact_position' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'status' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            Utilizer::create($request->all());

            return redirect()->route('utilizers.index')
                ->with('success', 'İstifadəçi uğurla əlavə edildi.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Xəta baş verdi: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Utilizer $utilizer)
    {
        $utilizer->load('deliveries');
        return view('utilizers.info', compact('utilizer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Utilizer $utilizer)
    {
        return view('utilizers.edit', compact('utilizer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Utilizer $utilizer)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'contact_full_name' => 'required|string|max:255',
            'contact_position' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'status' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $utilizer->update($request->all());

            return redirect()->route('utilizers.index')
                ->with('success', 'İstifadəçi məlumatları yeniləndi.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Xəta baş verdi: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Utilizer $utilizer)
    {
        try {
            // Əgər deliveries varsa, əvvəlcə onları yoxlayın
            if ($utilizer->deliveries()->count() > 0) {
                return redirect()->back()
                    ->with('error', 'Bu istifadəçinin çatdırılmaları var. Əvvəlcə onları silin.');
            }

            $utilizer->delete();

            return redirect()->route('utilizers.index')
                ->with('success', 'İstifadəçi silindi.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Xəta baş verdi: ' . $e->getMessage());
        }
    }

    /**
     * Toggle status of the utilizer.
     */
    public function toggleStatus(Utilizer $utilizer)
    {
        try {
            $utilizer->update(['status' => !$utilizer->status]);

            return redirect()->back()
                ->with('success', 'Status dəyişdirildi.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Xəta baş verdi: ' . $e->getMessage());
        }
    }
}
