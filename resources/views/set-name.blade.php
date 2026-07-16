<!DOCTYPE html>
<html lang="ja"> 
<head>
    <meta charset="UTF-8">
    <title>名前の登録</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    @if(session('message'))
        <div class="alert alert-waring">
            {{session('message')}}
        </div>
    @endif
    <h1>掲示板へようこそ！</h1>
    <p>ニックネームを入力して始めてください！</p>

    <form action="/set-name" method="POST">
        @csrf
        <input type="text"  name="name" placeholder="ニックネームを入力" requred>
        <button type="submit">登録して掲示板へ</button>
    </form>
</body>
</html>