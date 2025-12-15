@extends('layouts.app')

@section('title', 'Đăng ký')

@section('content')
<div class="flex min-h-screen items-center justify-center bg-gradient-to-br from-[#0f0f0f] to-[#1a0d2e] p-4 sm:p-6 lg:p-8">

    <!-- Card -->
    <div class="w-full max-w-md rounded-2xl bg-white/10 dark:bg-black/40 shadow-2xl ring-1 ring-white/10 p-8 space-y-8 backdrop-blur-md">

        <!-- Header -->
        <div class="text-center">
            <span class="material-symbols-outlined text-5xl text-primary">MusicApp</span>
            <h2 class="mt-4 text-3xl font-bold tracking-tight text-white">Tạo tài khoản mới</h2>

            <p class="mt-2 text-sm text-gray-300">
                Đã có tài khoản?
                <a href="{{ route('login') }}" class="font-medium text-primary hover:text-purple-400">
                    Đăng nhập
                </a>
            </p>
        </div>

        <!-- Errors -->
        @if ($errors->any())
            <div class="text-red-400 text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- Form -->
        <form action="{{ route('user.register.post') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Name -->
            <div class="relative">
                <span class="material-symbols-outlined absolute inset-y-0 left-3 flex items-center text-gray-400">
                    person
                </span>
                <input
                    id="name"
                    name="name"
                    type="text"
                    required
                    placeholder="Tên người dùng"
                    class="w-full rounded-lg border border-white/20 bg-white/10 py-3 pl-12 pr-3 text-white placeholder-gray-400 focus:ring-2 focus:ring-primary focus:outline-none"
                />
            </div>

            <!-- Email -->
            <div class="relative">
                <span class="material-symbols-outlined absolute inset-y-0 left-3 flex items-center text-gray-400">
                    mail
                </span>
                <input
                    id="email"
                    name="email"
                    type="email"
                    required
                    placeholder="Email"
                    class="w-full rounded-lg border border-white/20 bg-white/10 py-3 pl-12 pr-3 text-white placeholder-gray-400 focus:ring-2 focus:ring-primary focus:outline-none"
                />
            </div>

            <!-- Password -->
            <div class="relative">
                <span class="material-symbols-outlined absolute inset-y-0 left-3 flex items-center text-gray-400">
                    lock
                </span>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    placeholder="Mật khẩu"
                    class="w-full rounded-lg border border-white/20 bg-white/10 py-3 pl-12 pr-3 text-white placeholder-gray-400 focus:ring-2 focus:ring-primary focus:outline-none"
                />
            </div>

            <!-- Confirm Password -->
            <div class="relative">
                <span class="material-symbols-outlined absolute inset-y-0 left-3 flex items-center text-gray-400">
                    lock_reset
                </span>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    required
                    placeholder="Xác nhận mật khẩu"
                    class="w-full rounded-lg border border-white/20 bg-white/10 py-3 pl-12 pr-3 text-white placeholder-gray-400 focus:ring-2 focus:ring-primary focus:outline-none"
                />
            </div>

            <!-- Submit Button -->
            <button
    type="submit"
    class="w-full flex justify-center rounded-lg bg-primary px-4 py-3 font-semibold text-gray-900 shadow-lg shadow-primary/30 hover:bg-primary/90 transition"
>
    Đăng ký
</button>

        </form>

    </div>
</div>
@endsection
