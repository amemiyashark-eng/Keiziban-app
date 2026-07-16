<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Room;

class PostController extends Controller
{
    
    //全タスクのうち、残タスク一覧
    public function index($room_id)
    {
        if(!session()->has('name')){
            return redirect('/set-name')->with('message', 'セッションが切れたためもう一度始めてください！');
        }
        session(['room_id'=>$room_id]);
        $allposts = Post::where('room_id', $room_id)->latest()->get();
        $room = Room::find($room_id);
        return view('index', compact('allposts', 'room_id','room'));
    }
    //タスクの追加
    public function bbs(Request $request)
    {
        $request->validate([
            'message'=> 'required',
        ]);
        
        $post = new Post();
        $post->name = session('name');
        $post->room_id = session('room_id');
        $post->message = $request->message;

        if($request->hasFile('image')){
            $path = $request->file('image')->store('images','public');
            $post->image_path = $path;
        }

        $post->save();
        return redirect('/index/'.session('room_id'));//一覧へ戻る
    }
    public function saveName(Request $request)
    {
        session(['name' =>$request->name]);
        return redirect('/listup'); 
    }
    //部屋の作成
    public function addList(Request $request)
    {
        $room = new Room();
        $room->name =$request->name;
        $room->save();
        
        return redirect('/listup');
    }
    public function listup()
    {
        $allrooms = Room::all();
        return view('listup', compact('allrooms'));
    }
}
