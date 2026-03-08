<?php
namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ChatMessage;
use App\Models\Mission;


class ChatController extends Controller
{
    public function getMissionChat($id) {
        $messages = ChatMessage::where('mission_id', $id)
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $messages
        ]);
    }



    public function sendMessage(Request $request, $id) {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'text' => 'required|string'
        ]);

        $message = ChatMessage::create([
            'mission_id' => $id,
            'sender_id' => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'text' => $request->text,
            'isSender' => true,
            'time' => now()->format('H:i')
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Message sent',
            'data' => $message
        ]);
    }



    public function chatHistory() {
        $driverId = auth()->id();

        $history = ChatMessage::where('sender_id', $driverId)
            ->orWhere('receiver_id', $driverId)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('mission_id');

        return response()->json([
            'success' => true,
            'data' => $history
        ]);
    }
}
