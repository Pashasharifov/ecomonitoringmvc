<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query();
        $query->where('company_id', auth()->user()->company_id);
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'LIKE', "%{$search}%")
                    ->orWhere('last_name', 'LIKE', "%{$search}%")
                    ->orWhere('role', 'LIKE', "%{$search}%")
                    ->orWhere('id', 'LIKE', "%{$search}%");
            });
        }

        $sortBy = $request->get('sort_by', 'id');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $users = $query->paginate(15);

        return view('users.list', compact('users'));
    }
    public function create(): View
    {
        $companies = Company::all();
        return view('users.create', compact('companies'));
    }
    public function store(StoreUserRequest $request)
    {
        $validated = $request->validated();
        $validated['fin_code'] = strtoupper($validated['fin_code']);
        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        return redirect()
            ->route('users.index')
            ->with('success', 'İstifadəçi uğurla yaradıldı');
    }
    public function info(User $user)
    {
        return view('users.info', compact('user'));
    }
    public function edit(User $user)
    {
        $companies = Company::all();
        return view('users.edit', compact('user'), compact('companies'));
    }
    public function update(UpdateUserRequest $request, User $user)
    {
        $validated = $request->validated();
        if (isset($validated['fin_code']))
            $validated['fin_code'] = strtoupper($validated['fin_code']);

        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }

        $user->update($validated);
        return redirect()
            ->route('users.index')
            ->with('success', 'İstifadəçi uğurla yeniləndi');
    }
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Özünüzü silə bilməzsiniz');
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'İstifadəçi uğurla silindi');
    }
}
