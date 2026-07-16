<head>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
@if($errors->any())
    <div style="color:red; margin-bottom:10px;">
        @foreach($errors->all() as $error)
            <li>{{$error}}</li>
        @endforeach
    </div>
@endif
<div style="display:flex; gap: 40px;algin-items:flex-star;">
   
    <div style="flex:2;">
        <h1>投稿フォーム</h1>
        <p>{{session('name') }}でログイン中</p>
        <form action ="{{ url('/bbs/'. $room_id) }}" method="POST" enctype="multipart/form-data">
        @csrf 
            <textarea name="message" placeholder="メッセージ"></textarea>

            <input type="file" name="image" accept="image/*">

            <button type="submit">投稿する</button> 
        </form>
    </div>
    <div style="flex:1; background-color: #f0f0f0;padding 20px; border-radius:8px;">
        <p style="margin:0;font-size:0.9em; color:#666;">現在参加中の話題:</p>
        <h2 style="margn: 5px 0 0 0;">{{$room->name}} </h2>
        <a href="/listup">話題一覧を見る</a>
    </div>
</div>

<hr>
<h2>投稿一覧</h2>
@foreach($allposts as $post)
    <div class="post-card">
        
        <span style="color: #888; font-size:0.8em;">{{$post->created_at->format('Y-m-d H:i')}}</span>
        <span style="font-weight: bold; color: #333;">{{ $post->name}}</span>:
        <span style="margin-left:10px;" >{{ $post->message}}</span>
        @if($post->image_path)
            <img src="{{ asset('storage/'.$post->image_path)}}" style="max-width: 200px; display: block; margin-top: 10px;">
        @endif
    </div>
@endforeach
