@extends('layouts.app')

@section('title', 'Đăng nhập')

@section('content')
<div class="relative min-h-screen w-full flex items-center justify-center bg-cover bg-center"
     style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuC8g3Hx6NODQuhDM7Z5zm9DU2ThR5kxSBXruFK2rZFf628rR3Qi3VFlxaqqR1H34KXuvMsvg9mzUMEo2UzW88N5wGAGmIqdBaRGuK5R3ec-iZZwMMD--GgKegQaYQbrEJUQm1dZNxSI3tYFVGZ2F8TmuQwJj3AFXgjmZXiPjXW6JFIzBbL4V-PSJwD9DmUtRNez8d2OtpWcqhqoXy5NSqECh83sRcjFVv6AfqDQqn6f1hfMgEeiZYt21XfvFsXcmr5_j8SOpPb1jB0B');">
    
    <!-- Lớp phủ mờ -->
    <div class="absolute inset-0 bg-black/70 backdrop-blur-md"></div>

    <!-- Form -->
    <div class="relative w-full max-w-md rounded-2xl bg-white/10 dark:bg-black/40 shadow-2xl ring-1 ring-white/10 p-8">

        <!-- Logo + Tên -->
        <div class="flex items-center justify-center gap-3 pb-6">
            
            <span class="text-2xl font-bold text-white">Welcome MusicApp</span>
        </div>

        <h1 class="text-center text-3xl font-bold text-white mb-2">
            Chào mừng trở lại
        </h1>

        <p class="text-center text-slate-300 mb-6">
            Đăng nhập để bắt đầu nghe nhạc.
        </p>

        <!-- Form Login -->
        <form action="{{ route('login.submit') }}" method="POST" class="flex flex-col gap-5">
            @csrf

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-slate-200 mb-1">Email</label>
                <input 
                    type="email" 
                    name="email"
                    class="w-full rounded-lg border border-white/20 bg-white/10 px-4 py-3 text-white placeholder:text-slate-400 focus:ring-2 focus:ring-primary focus:outline-none"
                    placeholder="Nhập email của bạn"
                />
            </div>

            <!-- Password -->
            <div>
                <div class="flex justify-between items-center mb-1">
                    <label class="text-sm font-medium text-slate-200">Mật khẩu</label>
                    <a href="{{ route('password.request') }}" class="text-sm text-primary hover:underline">Quên mật khẩu?</a>
                </div>

                <div class="relative">
                    <input 
                        type="password" 
                        name="password"
                        class="w-full rounded-lg border border-white/20 bg-white/10 px-4 py-3 text-white placeholder:text-slate-400 focus:ring-2 focus:ring-primary focus:outline-none"
                        placeholder="Nhập mật khẩu của bạn"
                    />

                    <!-- Nút show/hide mật khẩu -->
                    <span class="material-symbols-outlined absolute right-3 top-3.5 text-slate-300 cursor-pointer"
                          onclick="togglePassword(this)">
                        visibility
                    </span>
                </div>
            </div>

            <!-- Nút Login -->
            <button 
                class="w-full h-12 rounded-lg bg-primary text-white font-bold shadow-lg shadow-primary/30 transition hover:bg-primary/90">
                Đăng nhập
            </button>
        </form>

        <!-- Link đăng ký -->
        <p class="text-center text-sm text-slate-300 mt-6">
            Chưa có tài khoản?
            <a href="{{ route('user.register') }}" class="text-primary font-medium hover:underline">
                Đăng ký
            </a>
        </p>

    </div>
</div>

<!-- Script hiện/ẩn mật khẩu -->
<script>
function togglePassword(icon) {
    const input = icon.previousElementSibling;
    if (input.type === "password") {
        input.type = "text";
        icon.innerHTML = "visibility_off";
    } else {
        input.type = "password";
        icon.innerHTML = "visibility";
    }
}
</script>
@endsection
