<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CommentController extends Controller
{
    publc function store(Request $request)
    {
        $request->validate(['comment' => 'required']);

        //コメントを保存する
        $post->comments()->create(['name' => session('name'),
        'comment' => $request->comment,]);
        //元の画面に戻る
        return back();
    }
}
