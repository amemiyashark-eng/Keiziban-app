<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function show($room_id)
    $room = Room:find($room_id);
    return view('index');
}
