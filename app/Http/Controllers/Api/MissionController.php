<?php
namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mission;


class MissionController extends Controller
{
    public function index() {
        $missions = Mission::all();

        return response()->json([
            'success' => true,
            'message' => 'Mission list',
            'data' => $missions
        ], 200);
    }



    public function show($id) {
        $mission = Mission::find($id);

        if (!$mission) {
            return response()->json([
                'success' => false,
                'message' => 'Mission not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Mission Details',
            'data' => $mission
        ], 200);
    }



    public function accept($id) {
        $mission = Mission::find($id);

        if(!$mission) {
            return response()->json([
                'success'   => false,
                'message'   => 'Mission not found'
            ], 404);
        }

        if($mission->status !== 'En attente') {
            return response()->json([
                'success' => false,
                'message' => 'Mission cannot be accepted'
            ], 400);
        }

        $mission->status = 'En cours'; 
        $mission->driver_id = auth()->id();  
        $mission->accepted_at = now();       
        $mission->save();

        return response()->json([
            'success' => true,
            'message' => 'Mission accepted successfully',
            'data' => $mission
        ]);
    }



    public function start($id) {
        $mission = Mission::find($id);

        if (!$mission) {
            return response()->json([
                'success' => false,
                'message' => 'Mission not found'
            ], 404);
        }

        if ($mission->status !== 'En cours') {
            return response()->json([
                'success' => false,
                'message' => 'Mission cannot be started'
            ], 400);
        }

        if ($mission->driver_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'You are not assigned to this mission'
            ], 403);
        }

        $mission->status = 'En livraison';
        $mission->started_at = now();
        $mission->save();

        return response()->json([
            'success' => true,
            'message' => 'Mission started successfully',
            'data' => $mission
        ], 200);
    }


    public function complete($id) {
        $mission = Mission::find($id);

        if(!$mission) {
            return response()->json([
                'success'   => false,
                'message'   => 'Mission not found'
            ], 404);
        }

        if ($mission->status !== 'En livraison') {
            return response()->json([
                'success'   => false,
                'message'   => 'Mission cannot be completed',
            ]);
        }

        if ($mission->driver_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'you are not assigned to this mission'
            ], 403);
        }

        $mission->status        = 'Terminé';
        $mission->completed_at = now();
        $mission->save();

        return response()->json([
            'success' => true,
            'message' => 'Mission completed successfully',
            'data' => $mission
        ], 200);
    }


    public function driverMissions() {
        $driverId = auth()->id();

        $missions = Mission::where('driver_id', $driverId) 
                            ->orderBy('created_at', 'desc')
                            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Driver missions fetched successfully',
            'data' => $missions
        ], 200);
    }
}