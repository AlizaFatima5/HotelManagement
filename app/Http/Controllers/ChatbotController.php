<?php

namespace App\Http\Controllers;
use App\Models\Room;

use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    //
     public function getRoomInfo(Request $request)
    {
        $rooms = Room::all(['id','room_title','image','price','wifi','room_type','room_category']);

        return response()->json([
            'rooms' => $rooms
        ]);
    }
}


