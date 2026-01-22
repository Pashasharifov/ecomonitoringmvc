<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $query = Company::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('legal_name', 'like', "%{$search}%")
                    ->orWhere('voen', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $companies = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('companies.list', compact('companies'));
    }
    public function create()
    {
        return view('companies.create');
    }
    public function store(StoreCompanyRequest $request)
    {
        $validated = $request->validated();
        Company::create([
            'uuid' => (string) Str::uuid(),
            'voen' => $validated['voen'],
            'legal_name' => $validated['legal_name'],
            'status' => $validated['status'] ?? 0,
        ]);

        return redirect()
            ->route('companies.index')
            ->with('success', 'Şirkət uğurla əlavə edildi');
    }
    public function info(Company $company)
    {
        $company->load(['users', 'cars']);
        return view('companies.info', compact('company'));
    }
    public function edit(Company $company)
    {
        $company->load(['users', 'cars']);
        return view('companies.edit', compact('company'));
    }
    public function update(UpdateCompanyRequest $request, Company $company)
    {
        $company->update([
            'voen' => $request->voen,
            'legal_name' => $request->legal_name,
            'status' => $request->boolean('status', false),
        ]);

        return redirect()
            ->route('companies.index')
            ->with('success', 'Şirkət məlumatları uğurla yeniləndi');
    }
    public function destroy(Company $company)
    {
        if ($company->users()->count() > 0 || $company->cars()->count() > 0) {
            return redirect()
                ->back()
                ->with('error', 'Bu şirkətə bağlı istifadəçilər və ya avtomobillər mövcuddur');
        }

        $company->delete();

        return redirect()
            ->route('companies.index')
            ->with('success', 'Şirkət uğurla silindi');
    }
}
