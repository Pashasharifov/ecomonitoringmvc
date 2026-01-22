<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\User;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $query = Car::with(['user', 'company']);

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('dqn', 'like', "%{$search}%")
                    ->orWhere('marka', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%")
                    ->orWhereHas('user', function($q) use ($search) {
                        $q->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('company', function($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            });
        }
        // Filters
        if ($request->has('dqn') && $request->dqn != '') {
            $query->where('dqn', 'like', "%{$request->dqn}%");
        }

        if ($request->has('marka') && $request->marka != '') {
            $query->where('marka', 'like', "%{$request->marka}%");
        }

        if ($request->has('model') && $request->model != '') {
            $query->where('model', 'like', "%{$request->model}%");
        }

        if ($request->has('year_min') && $request->year_min != '') {
            $query->where('year', '>=', $request->year_min);
        }

        if ($request->has('year_max') && $request->year_max != '') {
            $query->where('year', '<=', $request->year_max);
        }
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $cars = $query->latest()->paginate(15);

        return view('cars.list', compact('cars'));
    }

    public function create()
    {
        $users = User::all();
        $companies = Company::all();
        return view('cars.create', compact('users', 'companies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'dqn' => 'nullable|string|max:255',
            'user_id' => 'required|exists:users,id',
            'company_id' => 'required|exists:companies,id',
            'status' => 'boolean',
            'marka' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'empty_weight' => 'nullable|numeric|min:0',
            'license_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'note' => 'nullable|string|max:1000',
        ]);

        // File upload
        if ($request->hasFile('license_file')) {
            $validated['license_file'] = $request->file('license_file')
                ->store('licenses', 'public');
        }

        $car = Car::create($validated);

        return redirect()
            ->route('cars.index')
            ->with('success', 'Avtomobil uğurla əlavə edildi!');
    }

    public function info(Car $car)
    {
        $car->load(['user', 'company', 'actions']);

        return view('cars.info', compact('car'));
    }

    public function edit(Car $car)
    {
        $users = User::all();
        $companies = Company::all();
        return view('cars.edit', compact('car', 'users', 'companies'));
    }

    public function update(Request $request, Car $car)
    {
        $validated = $request->validate([
            'dqn' => 'nullable|string|max:255',
            'user_id' => 'required|exists:users,id',
            'company_id' => 'required|exists:companies,id',
            'status' => 'boolean',
            'marka' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'empty_weight' => 'nullable|numeric|min:0',
            'license_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,word|max:2048',
            'note' => 'nullable|string|max:1000',
        ]);

        if ($request->hasFile('license_file')) {
            if ($car->license_file) {
                Storage::disk('public')->delete($car->license_file);
            }

            $validated['license_file'] = $request->file('license_file')
                ->store('licenses', 'public');
        }
        $car->update($validated);
        return redirect()
            ->route('cars.index')
            ->with('success', 'Avtomobil məlumatları yeniləndi!');
    }

    public function destroy(Car $car)
    {
        if ($car->license_file) {
            Storage::disk('public')->delete($car->license_file);
        }

        $car->delete();

        return redirect()
            ->route('cars.index')
            ->with('success', 'Avtomobil silindi!');
    }
}
