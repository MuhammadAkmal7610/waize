<?php
namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Alert;


class AlertController extends Controller
{
    public function index() {
        $alerts = Alert::latest()->get();

        return response()->json([
            'status' => true,
            'data' => $alerts
        ]);
    }



    public function markAsRead($id) {
        $alert = Alert::find($id);

        if (!$alert) {
            return response()->json([
                'status' => false,
                'message' => 'Alert not found'
            ]);
        }

        $alert->isRead = true;
        $alert->save();

        return response()->json([
            'status' => true,
            'message' => 'Alert marked as read'
        ]);
    }


    

    public function unreadCount() {
        $count = Alert::where('isRead', 0)->count();

        return response()->json([
            'status' => true,
            'unread_count' => $count
        ]);
    }

    
    

    public function destroy($id) {
        $alert = Alert::find($id);

        if (!$alert) {
            return response()->json([
                'status' => false,
                'message' => 'Alert not found'
            ]);
        }

        $alert->delete();

        return response()->json([
            'status' => true,
            'message' => 'Alert deleted successfully'
        ]);
    }
}
