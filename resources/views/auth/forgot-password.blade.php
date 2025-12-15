@extends('layouts.app')

@section('title', 'Quên mật khẩu')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 p-6">
    <div class="w-full max-w-md bg-white shadow-lg rounded-xl p-6">

        <h2 class="text-2xl font-bold text-center mb-4">Quên mật khẩu?</h2>

        @if (session('status'))
            <div class="mb-4 p-3 bg-green-100 text-green-600 rounded font-medium">
                {{ session('status') }}
            </div>
        @else
            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <label class="block mb-2 font-medium text-black">Email khôi phục</label>

                <input type="email" name="email"
                    class="w-full px-4 py-3 rounded-lg bg-black/10 border border-black/20 text-black"
                    required>

                <button
                    class="mt-4 w-full bg-primary text-black font-bold border border-black py-3 rounded-lg hover:bg-primary/80">
                    Gửi liên kết đặt lại mật khẩu
                </button>
            </form>
        @endif
    </div>
</div>
@endsection
