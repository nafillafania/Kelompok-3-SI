<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Masuk · SPK Supplier</title>
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="login-page">
<div class="login">
  <div class="hero">
    <h1>Sistem Pendukung Keputusan Supplier</h1>
    <p>Penilaian supplier bahan baku dengan metode Weighted Product, dilengkapi evaluasi dan model prediksi.</p>
  </div>
  <form class="formbox" method="POST" action="{{ route('login.post') }}">@csrf
    <h2>Masuk ke aplikasi</h2>
    @if($errors->any())<div class="err">{{ $errors->first() }}</div>@endif
    <label>Email</label><input type="email" name="email" value="{{ old('email') }}" required autofocus>
    <label>Password</label><input type="password" name="password" required>
    <label><input type="checkbox" name="remember"> Ingat saya</label>
    <button class="btn" style="width:100%;margin-top:14px">Masuk</button>
  </form>
</div></body></html>
