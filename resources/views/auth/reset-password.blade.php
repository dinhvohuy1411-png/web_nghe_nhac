@extends('layouts.app')

@section('title', 'Đặt lại mật khẩu')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 p-6">
    <div class="w-full max-w-md bg-white shadow-lg rounded-xl p-6">
        
        <h2 class="text-2xl font-bold text-center mb-4">Đặt lại mật khẩu</h2>

        <form method="POST" action="{{ route('password.update') }}">
    @csrf

    <input type="hidden" name="token" value="{{ $token }}">

    <label>Email</label>
    <input type="email" name="email"
           value="{{ request('email') }}"
           readonly
           class="w-full border px-4 py-3 rounded mb-3">

    <label>Mật khẩu mới</label>
    <input type="password" name="password"
           class="w-full border px-4 py-3 rounded mb-3" required>

    <label>Xác nhận mật khẩu</label>
    <input type="password" name="password_confirmation"
           class="w-full border px-4 py-3 rounded mb-4" required>

    <button class="w-full bg-primary text-black py-3 rounded font-bold">
        Đặt lại mật khẩu
    </button>
</form>


    </div>
</div>
@endsection
