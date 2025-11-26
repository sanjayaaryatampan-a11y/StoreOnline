@extends('layout.app')
@section('title','Login')
@section('content')
<div class="auth-box">
    <h2>Login</h2>
    @if($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif
    <form action="{{ route('login.perform') }}" method="POST">
        @csrf
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
    <a href="{{ route('register.show') }}">Belum punya akun? Register</a>
</div>
@endsection
