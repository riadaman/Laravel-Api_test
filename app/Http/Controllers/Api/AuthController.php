<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AuthRequest;
use App\Services\AuthService;
use App\Helpers\ResponseHelper;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(AuthRequest $request, AuthService $authService)
    {
        try {
            $user = $authService->register($request);

            if ($user) {
                return ResponseHelper::success($user, 'User registered successfully', 'success', 201);
            }

            return ResponseHelper::error('User registration failed', 'error', 400);
        } catch (\Throwable $e) {
            Log::error('Registration error: '.$e->getMessage().' in file '.$e->getFile().' on line '.$e->getLine());

            return response()->json([
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
            ], 500);
        }
    }

    public function login(Request $request)
    {
        try{
            if(!Auth::attempt(['email' => $request->email,'password' => $request->password,])){
                return ResponseHelper::error(
                    'Invalid credentials',
                    'error',
                    401
                );
            }
            $user = Auth::user();
            $token = $user->createToken('auth_token')->plainTextToken;
            return ResponseHelper::success(
                [
                    'user' => $user,
                    'token' => $token
                ],
                'User logged in successfully',
                'success',
                200
            );
       }
         catch (\Exception $e) {
                Log::error('User login failed: ' . $e->getMessage() . '-Line: ' . $e->getLine());
                return ResponseHelper::error(
                 'User login failed',
                 'error',
                 500
                );
          }
    }
}
