@extends('layouts.app')

@section('title', 'Trang chủ')

@section('content')

<div class="relative flex min-h-screen w-full flex-col">
<!-- TopNavBar -->
<header class="flex items-center justify-between whitespace-nowrap border-b border-solid border-zinc-200 dark:border-white/10 px-4 sm:px-6 lg:px-10 py-3">
<div class="flex items-center gap-4 text-zinc-900 dark:text-white">
<div class="size-6">
<svg fill="none" viewbox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
<path d="M36.7273 44C33.9891 44 31.6043 39.8386 30.3636 33.69C29.123 39.8386 26.7382 44 24 44C21.2618 44 18.877 39.8386 17.6364 33.69C16.3957 39.8386 14.0109 44 11.2727 44C7.25611 44 4 35.0457 4 24C4 12.9543 7.25611 4 11.2727 4C14.0109 4 16.3957 8.16144 17.6364 14.31C18.877 8.16144 21.2618 4 24 4C26.7382 4 29.123 8.16144 30.3636 14.31C31.6043 8.16144 33.9891 4 36.7273 4C40.7439 4 44 12.9543 44 24C44 35.0457 40.7439 44 36.7273 44Z" fill="currentColor"></path>
</svg>
</div>
<h2 class="text-lg font-bold tracking-tight">MusicApp</h2>
</div>
<div class="flex flex-1 items-center justify-end gap-6">
<nav class="hidden md:flex items-center gap-6">
<a class="text-sm font-medium text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-white transition-colors" href="{{route('home')}}">Trang chủ</a>
<a class="text-sm font-medium text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-white transition-colors" href="#">Khám phá</a>
<a class="text-sm font-medium text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-white transition-colors" href="#">Thư viện</a>
<a class="text-sm font-medium text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-white transition-colors">{{ Auth::user()->name }}</a>
</nav>
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-9" data-alt="User avatar placeholder image" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBfHdYGNWEqOSUGOXb1oO7eYjC_xEcdrirYnOF1YXOYFjznUfG1VNagvh-dUdKzpOdXQlvTiqQmmPdcfnGO-MD4oMLwu93Jex3B8BdyxMu7HBlH2vJP6zP50vX5x7WBW1_ge04ParDXygJEg9q4ii7nxGrEv7p1HKsw86CHWXyOEoG8cwNAK5FWTYZpwY2lE4HjdrEvhBLSX8ltfUxMZmqQPkUuto3mHc0ibxRHvOnSdhKwq85Qdf-oYsAzpc3cANM92WQYjkgPACPZ");'></div>
</div>
</header>
<!-- Main Content -->
<main class="flex-1 px-4 py-8 sm:px-6 lg:px-8">
<div class="mx-auto max-w-6xl">
<!-- Breadcrumbs -->
<div class="flex flex-wrap gap-2 pb-4">
<a class="text-sm font-medium text-zinc-500 dark:text-zinc-400 hover:text-primary" href="#">Giỏ hàng</a>
<span class="text-sm font-medium text-zinc-500 dark:text-zinc-400">/</span>
<a class="text-sm font-medium text-zinc-500 dark:text-zinc-400 hover:text-primary" href="#">Giao hàng</a>
<span class="text-sm font-medium text-zinc-500 dark:text-zinc-400">/</span>
<span class="text-sm font-medium text-zinc-900 dark:text-white">Thanh toán</span>
</div>
<!-- Page Heading -->
<div class="flex flex-wrap items-end justify-between gap-4 pb-8">
<div class="flex flex-col gap-1">
<p class="text-3xl font-bold tracking-tight text-zinc-900 dark:text-white">Thanh toán an toàn</p>
<p class="text-base font-normal text-zinc-600 dark:text-zinc-400">Giao dịch của bạn được mã hóa và bảo mật</p>
</div>
</div>
<div class="grid grid-cols-1 gap-12 lg:grid-cols-3">
<!-- Left Column: Payment Details -->
<div class="flex flex-col gap-8 lg:col-span-2">
<!-- SectionHeader -->
<h2 class="text-xl font-bold tracking-tight text-zinc-900 dark:text-white">Chọn phương thức thanh toán</h2>
<!-- RadioList -->
<div class="flex flex-col gap-3">
<label class="flex cursor-pointer items-center gap-4 rounded-xl border border-zinc-200 dark:border-white/20 p-4 transition-all has-[:checked]:border-primary has-[:checked]:ring-2 has-[:checked]:ring-primary/50">
<input class="h-5 w-5 border-2 border-zinc-300 dark:border-white/30 bg-transparent text-primary focus:ring-primary dark:checked:bg-primary dark:focus:ring-offset-background-dark" name="payment_method" type="radio" value="momo"/>
<div class="flex grow flex-col" id="momo-option">
<p class="text-sm font-medium text-zinc-900 dark:text-white">Ví điện tử (Momo/ZaloPay)</p>
<p class="text-sm font-normal text-zinc-600 dark:text-zinc-400">Thanh toán nhanh chóng và tiện lợi</p>
</div>
</label>
<label class="flex cursor-pointer items-center gap-4 rounded-xl border border-zinc-200 dark:border-white/20 p-4 transition-all has-[:checked]:border-primary has-[:checked]:ring-2 has-[:checked]:ring-primary/50">
<input class="h-5 w-5 border-2 border-zinc-300 dark:border-white/30 bg-transparent text-primary focus:ring-primary dark:checked:bg-primary dark:focus:ring-offset-background-dark" name="payment_method" type="radio" value="bank"/>
<div class="flex grow flex-col" id="bank-transfer-option">
<p class="text-sm font-medium text-zinc-900 dark:text-white">Chuyển khoản ngân hàng</p>
<p class="text-sm font-normal text-zinc-600 dark:text-zinc-400">Chuyển khoản trực tiếp từ ngân hàng của bạn</p>
</div>
</label>
</div>
<!-- Right Column: Order Summary -->
<div class="lg:col-span-1" style="float: left;">
<div class="rounded-xl border border-zinc-200 dark:border-white/20 bg-white dark:bg-background-dark/50 p-6 sticky top-8">
<h3 class="text-xl font-bold tracking-tight text-zinc-900 dark:text-white mb-6">Tóm tắt đơn hàng</h3>
<div class="space-y-4">
<div class="flex justify-between items-center text-sm">
<p class="text-zinc-600 dark:text-zinc-400">{{ $package['name'] }}</p>
<p class="font-medium text-zinc-900 dark:text-white">{{number_format($package['price'],0, ',', '.')}}</p>
</div>
<div class="flex justify-between items-center text-sm">
<p class="text-zinc-600 dark:text-zinc-400">Thuế (VAT)</p>
<p class="font-medium text-zinc-900 dark:text-white">Đã bao gồm</p>
</div>
</div>
<div class="my-6 h-px w-full bg-zinc-200 dark:bg-white/20"></div>

<form method="GET" action="{{ route('user.payment') }}">
    <input type="hidden" name="plan" value="{{ $plan }}">

    <div class="flex flex-col gap-2">
        <label class="text-sm font-medium text-zinc-700 dark:text-zinc-300">
            @if($discountPercent > 0)
            <div class="flex justify-between text-sm text-green-500">
              <span>Giảm giá ({{ $discountPercent }}%)</span>
              <span>-{{ number_format($package['price'] - $total, 0, ',', '.') }}₫</span>
            </div>
            @endif
        </label>

        <div class="flex gap-2">
            <input
                name="discount"
                value="{{ request('discount') }}"
                class="flex-grow rounded-lg border-zinc-300 dark:border-white/20 bg-white dark:bg-white/5 p-3 text-sm"
                placeholder="Nhập mã của bạn"
            >

            <button
                type="submit"
                class="flex h-11 min-w-[84px] items-center justify-center rounded-lg bg-zinc-200 dark:bg-white/10 px-4 text-sm font-bold"
            >
                Áp dụng
            </button>
        </div>
    </div>
</form>

<div class="my-6 h-px w-full bg-zinc-200 dark:bg-white/20"></div>
<div class="flex justify-between items-baseline mb-6">
<p class="text-base font-medium text-zinc-600 dark:text-zinc-300">Tổng cộng</p>
<p class="text-2xl font-bold text-zinc-900 dark:text-white">
  {{ number_format($total, 0, ',', '.') }}₫
</p>
</div>
<form method="POST" action="{{ route('payment.process') }}">
    @csrf

    <input type="hidden" name="plan" value="{{ $plan }}">
    <input type="hidden" name="discount" value="{{ request('discount') }}">

    <button
        type="submit"
        class="flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-primary text-black font-bold"
    >
        <span class="material-symbols-outlined">lock</span>
        <span>Thanh toán ngay</span>
    </button>
</form>
<p class="mt-4 text-center text-xs text-zinc-500 dark:text-zinc-400">Bằng cách nhấp vào "Thanh toán ngay", bạn đồng ý với <a class="underline hover:text-primary" href="#">Điều khoản Dịch vụ</a> và <a class="underline hover:text-primary" href="#">Chính sách Bảo mật</a> của chúng tôi.</p>
</div>
</div>
</div>
</div>
</main>
<!-- Footer -->
<footer class="w-full border-t border-zinc-200 dark:border-white/10 px-4 sm:px-6 lg:px-8">
<div class="mx-auto max-w-6xl py-6 flex flex-col sm:flex-row justify-between items-center gap-4">
<p class="text-sm text-zinc-500 dark:text-zinc-400">© 2025 MusicApp. All rights reserved.</p>
<div class="flex gap-4">
<a class="text-sm text-zinc-500 dark:text-zinc-400 hover:text-primary" href="#">Terms of Service</a>
<a class="text-sm text-zinc-500 dark:text-zinc-400 hover:text-primary" href="#">Privacy Policy</a>
</div>
</div>
</footer>
</div>
<script>
document.querySelectorAll('input[name="payment_method"]').forEach(el => {
    el.addEventListener('change', () => {
        document.querySelectorAll('.payment-box').forEach(b => b.classList.add('hidden'));
        if (el.value === 'momo') document.getElementById('momo-option').classList.remove('hidden');
        if (el.value === 'bank') document.getElementById('bank-transfer-option').classList.remove('hidden');
    });
});
</script>

@endsection