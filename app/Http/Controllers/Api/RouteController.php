<?php
namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Route;


class RouteController extends Controller
{
    public function calculate(Request $request) {
        $request->validate([
            'pickupLocation' => 'required|string',
            'dropoffLocation' => 'required|string',
            'distance' => 'required|numeric'
        ]);

        $distance = $request->distance;
        $baseFare = 500;
        $perKmCharge = 150;

        $totalFee = $baseFare + ($distance * $perKmCharge);

        $timeMinutes = ($distance / 30) * 60;
        $estimatedTime = round($timeMinutes) . " min";

        $route = Route::create([
            'id' => (string) Str::uuid(),
            'distance' => $distance,
            'estimatedTime' => $estimatedTime,
            'baseFare' => $baseFare,
            'perKmCharge' => $perKmCharge,
            'totalFee' => $totalFee,
            'pickupLocation' => $request->pickupLocation,
            'dropoffLocation' => $request->dropoffLocation
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Route calculated successfully',
            'data' => $route
        ]);
    }




    public function estimate(Request $request) {
        $distance = $request->distance ?? 0;

        $baseFare = 500;
        $perKmCharge = 150;

        $totalFee = $baseFare + ($distance * $perKmCharge);

        $timeMinutes = ($distance / 30) * 60;
        $estimatedTime = round($timeMinutes) . " min";

        return response()->json([
            'distance' => $distance,
            'estimatedTime' => $estimatedTime,
            'baseFare' => $baseFare,
            'perKmCharge' => $perKmCharge,
            'totalFee' => $totalFee
        ]);
    }
}