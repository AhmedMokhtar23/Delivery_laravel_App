<?php

namespace App\Http\Controllers\Api;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\DriverResource;

use App\Models\DriverLocation;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DriverController extends Controller
{
    /**
     * Update Driver Profile
     */
    public function updateProfile(Request $request)
    {
        $driver = $request->user();

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|unique:drivers,email,' . $driver->id,
            'password' => 'sometimes|nullable|string|min:6',
        ]);

        $driver->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'تم تحديث ملف السائق بنجاح',
            'data' => [
                'driver' => new DriverResource($driver),
            ]
        ]);
    }


    public function TrackLocation(Request $request)
    {
        if (!Order::where('driver_id', $request->user()->id)->where('status', OrderStatus::Moving)->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'لا يوجد طلبات فى حالة نقل',
            ]);
        }
        $validated = $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $location = DriverLocation::where('driver_id', $request->user()->id)->firstOrNew();

        $location->driver_id = $request->user()->id;
        $location->latitude = $validated['latitude'];
        $location->longitude = $validated['longitude'];

        $location->save();

        return response()->json([
            'status' => true,
            'message' => 'تم تحديث موقع السائق',
        ]);
    }
}
