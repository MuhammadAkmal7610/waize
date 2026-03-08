<?php
namespace App\Http\Controllers\api;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Earning;


class EarningController extends Controller
{
    public function index() {
        $driverId = auth()->id();
        $earnings = Earning::where('driver_id', $driverId)
                            ->orderBy('date', 'desc')
                            ->get();

        return response()->json([
            'success'   => true,
            'message'   => 'Driver earnings list',
            'data'      => $earnings
        ]);
    }



    public function summary() {
        $driverId = auth()->id();

        $total = Earning::where('driver_id', $driverId)
                        ->where('status', 'Validé')
                        ->sum('amount');

        $today = Earning::where('driver_id', $driverId)
                        ->where('status', 'Validé')
                        ->whereDate('date', now()->toDateString())
                        ->sum('amount');

        $monthly = Earning::where('driver_id', $driverId)
                        ->where('status', 'Validé')
                        ->whereMonth('date', now()->month())
                        ->whereYear('date', now()->year)
                        ->sum('amount');

        return response()->json([
            'success' => true,
            'data' => [ 
                'total_earnings' => $total,
                'today_earnings' => $today,
                'monthly_earnings' => $monthly
            ]
        ]);
    }

    

    public function show($id) {
        $earning = Earning::find($id);

        if (!$earning) {
            return response()->json([
                'success' => false,
                'message' => 'Earning not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $earning
        ]);
    }
}
