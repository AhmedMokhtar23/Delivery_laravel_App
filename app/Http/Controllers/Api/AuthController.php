<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DriverResource;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Driver Login
     */
    public function driverLogin(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        $driver = Driver::whereRaw('LOWER(email) = ?', [strtolower($validated['email'])])->first();

        if (!$driver || !Hash::check($validated['password'], $driver->password)) {
            throw ValidationException::withMessages([
                'email' => ['بيانات السائق غير صحيحة'],
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'تم تسجيل الدخول بنجاح',
            'data' => [
                'driver' => new DriverResource($driver),
                'token' => $driver->createToken('auth_token')->plainTextToken,
            ],
        ]);
    }

    /**
     * Driver Logout
     */
    public function driverLogout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'status' => true,
            'message' => 'تم تسجيل الخروج بنجاح',
        ]);
    }


    /**
     * Verify Driver Token
     */
    public function verifyToken(Request $request)
    {
        return response()->json([
            'status' => true,
            'message' => 'رمز الدخول صالح',
            'data' => [
                'driver' => new DriverResource($request->user()),
            ],
        ]);
    }
}
