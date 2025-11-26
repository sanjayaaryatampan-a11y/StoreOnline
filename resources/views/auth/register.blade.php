@extends('layout.app')
@section('title','Register')
@section('content')
<div class="auth-box">
    <h2>Register</h2>
    @if($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif
    <form action="{{ route('register.perform') }}" method="POST">
        @csrf
        <input type="text" name="nama" placeholder="Nama" value="{{ old('nama') }}" required>
        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>
        <select name="role" required>
            <option value="customer" {{ old('role')=='customer'?'selected':'' }}>Customer</option>
            <option value="admin" {{ old('role')=='admin'?'selected':'' }}>Admin</option>
        </select>
        <button type="submit">Register</button>
    </form>
    <a href="{{ route('login.show') }}">Sudah punya akun? Login</a>
</div>
@endsection
