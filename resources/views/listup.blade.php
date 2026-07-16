<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>リストの一覧</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <h1>本日の話題</h1>
    <p>新しく話題を作成して始めよう！</p>
    @if($allrooms->isNotEmpty())
        <div style="border: 1px solid:#ccc; padding:10px;border-radus: 8px;">
            @foreach($allrooms as $room)
                <li>
                    {{ $room->name }}
                    <a href="/index/{{$room->id}}"> 参加</a>
                </li>
            @endforeach
        </div>
    @endif
            
    <form action="/set-room" method="POST">
        @csrf 
        <input type="text" name="name" placeholder="話題を作成しましょう！">
        <button type="submit">話題を作成しして話そう！</button>
    </form>
</body>
</html>