<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Register new user
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fin_code' => 'required|string|size:7|unique:users',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'birth_date' => 'required|date',
            'company_id' => 'required|exists:companies,id',
            'email' => 'nullable|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'nullable|string|in:admin,user,driver',
            'status' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'fin_code' => strtoupper($request->fin_code),
            'company_id' => $request->company_id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'father_name' => $request->father_name,
            'birth_date' => $request->birth_date,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role ?? 'user',
            'status' => $request->status ?? true,
        ]);

        $token = Auth::guard('api')->login($user);

        return response()->json([
            'success' => true,
            'message' => 'User registered successfully',
            'user' => [
                'id' => $user->id,
                'fin_code' => $user->fin_code,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'father_name' => $user->father_name,
                'company_id' => $user->company_id,
                'role' => $user->role,
                'status' => $user->status,
            ],
            'token' => $token,
        ], 201);
    }

    /**
     * Login user with FIN code and password
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fin_code' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // FIN code-u uppercase et
        $credentials = [
            'fin_code' => strtoupper($request->fin_code),
            'password' => $request->password,
        ];

        // Status yoxlaması əlavə et
        $user = User::where('fin_code', $credentials['fin_code'])->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid FIN code or password'
            ], 401);
        }

        if (!$user->status) {
            return response()->json([
                'success' => false,
                'message' => 'Your account is inactive. Please contact administrator.'
            ], 403);
        }

        $token = Auth::guard('api')->attempt($credentials);
        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid FIN code or password'
            ], 401);
        }

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'user' => [
                'id' => $user->id,
                'fin_code' => $user->fin_code,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'father_name' => $user->father_name,
                'company_id' => $user->company_id,
                'company' => $user->company,
                'role' => $user->role,
                'status' => $user->status,
            ],
            'token' => $token,
        ]);
    }

    /**
     * Logout user (Invalidate token)
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout()
    {
        Auth::guard('api')->logout();

        return response()->json([
            'success' => true,
            'message' => 'Successfully logged out'
        ]);
    }

    /**
     * Refresh a token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh()
    {
        $user = Auth::guard('api')->user();  //
        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'fin_code' => $user->fin_code,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'company_id' => $user->company_id,
                'role' => $user->role,
            ],
            'token' => Auth::guard('api')->refresh(),
        ]);
    }

    /**
     * Get the authenticated User
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function me()
    {
        $user = Auth::guard('api')->user();
        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'fin_code' => $user->fin_code,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'father_name' => $user->father_name,
                'birth_date' => $user->birth_date,
                'company_id' => $user->company_id,
                'company' => $user->company,
                'email' => $user->email,
                'role' => $user->role,
                'status' => $user->status,
                'cars' => $user->cars,
            ]
        ]);
    }
}
