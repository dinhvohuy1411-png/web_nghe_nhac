@extends('layouts.app')

@section('title', 'Đăng ký tài khoản VIP - MusicApp')

@section('content')
<div class="bg-[#0f0f0f] text-white min-h-screen">
   
<div class="relative flex min-h-screen w-full flex-col">
<div class="flex h-full grow flex-col items-center">
<!-- TopNavBar -->
<header class="flex w-full max-w-5xl items-center justify-between whitespace-nowrap border-b border-solid border-white/10 px-4 sm:px-10 py-3">
<div class="flex items-center gap-4 text-white">
<div class="size-6 text-primary">
<svg fill="none" viewbox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
<path d="M36.7273 44C33.9891 44 31.6043 39.8386 30.3636 33.69C29.123 39.8386 26.7382 44 24 44C21.2618 44 18.877 39.8386 17.6364 33.69C16.3957 39.8386 14.0109 44 11.2727 44C7.25611 44 4 35.0457 4 24C4 12.9543 7.25611 4 11.2727 4C14.0109 4 16.3957 8.16144 17.6364 14.31C18.877 8.16144 21.2618 4 24 4C26.7382 4 29.123 8.16144 30.3636 14.31C31.6043 8.16144 33.9891 4 36.7273 4C40.7439 4 44 12.9543 44 24C44 35.0457 40.7439 44 36.7273 44Z" fill="currentColor"></path>
</svg>
</div>
<h2 class="text-white text-lg font-bold leading-tight tracking-[-0.015em]">MusicApp</h2>
</div>
<div class="hidden sm:flex flex-1 justify-end gap-8">
<div class="flex items-center gap-9">
<a class="text-white/80 hover:text-white transition-colors text-sm font-medium leading-normal" href="{{route('home')}}">Trang chủ</a>
<a class="text-white/80 hover:text-white transition-colors text-sm font-medium leading-normal" href="#">Khám phá</a>
<a class="text-white/80 hover:text-white transition-colors text-sm font-medium leading-normal" href="#">Thư viện</a>
</div>
</div>
<div class="flex items-center gap-4">
<button class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-white text-sm font-bold leading-normal tracking-[0.015em]">
<span class="truncate">{{ Auth::user()->name }}</span>
</button>
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" data-alt="User avatar placeholder" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBKHQ-E2Fi3LjOoda5Np2BpgD54QSVhEUorSNEUZnKaQyUK1_1bxwAUX0L1Cz37X9Yo8LWubKgc4f9dpQpXy1hflADMYgAjm2OutIheyYf3H3Kj47O0Hw5ePPsEefjYtB4Ws_xSj5ETp20_QZrOAKB6dw2xC6lIaNmyqIKA2K4nGwzAbo3jeJYzytCB-gxYJXBK0mLzyv4_AfmlBi-xUUWQ5PfoSeVGJAUKnco6yuQJU61C_DsJctv3eJrzQp3AN4VGyMIDoBxrhO7H");'></div>
</div>
</header>
<main class="flex w-full max-w-5xl flex-1 flex-col px-4 sm:px-0 py-5">
<!-- HeroSection -->
<div class="@container">
<div class="p-0 @[480px]:p-4">
<div class="flex min-h-[480px] flex-col gap-6 bg-cover bg-center bg-no-repeat @[480px]:gap-8 @[480px]:rounded-xl items-center justify-center p-4" data-alt="Abstract purple and blue soundwave background" style='background-image: linear-gradient(rgba(25, 16, 34, 0.7) 0%, rgba(25, 16, 34, 0.9) 100%), url("https://lh3.googleusercontent.com/aida-public/AB6AXuDLFnUopqBRRTNUD_9dEuWjl1R0NQFdbNwMKDzeS5e6Lz4ZIrlxXXNjokh5BmmAle5lYgvQCXjLpS1AOGs8h6TGOxASMDypDs6ra48FtgST4MpEyBlJv5KaayUty5k9NfAh7jkgPNov3Tt1STNvZMmienuUwBx-QRMsABeLJgyZn7Dm1YvzQwCVhJR-N5EeCdWSWVErj_-ypRGzbOpAqW6QHHK7IaFmhviv3RygOc8ttBCSrTjDv0x6IyaHmHWC6-o2B6XmM7IXK6ur");'>
<div class="flex flex-col gap-4 text-center">
<h1 class="text-white text-4xl font-black leading-tight tracking-[-0.033em] @[480px]:text-5xl">Trải nghiệm âm nhạc không giới hạn</h1>
<h2 class="text-white/80 text-base font-normal leading-normal @[480px]:text-lg max-w-2xl mx-auto">Nâng cấp lên VIP để tận hưởng âm nhạc chất lượng cao, không quảng cáo, nghe offline và nhiều đặc quyền khác.</h2>
</div>
<a href="#vip-packages"
   class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center
          overflow-hidden rounded-lg h-12 px-6 bg-primary text-white text-base
          font-bold leading-normal tracking-[0.015em] hover:bg-primary/90 transition-colors">
    Nâng cấp VIP ngay
</a>
</div>
</div>
</div>
<!-- SectionHeader for Features -->
<h2 class="text-white text-[22px] font-bold leading-tight tracking-[-0.015em] px-4 sm:px-0 pb-3 pt-10 sm:pt-16">Đặc quyền dành riêng cho tài khoản VIP</h2>
<!-- FeatureSection -->
<div class="px-4 sm:px-0 py-6">
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
<div class="flex flex-1 gap-4 rounded-xl border border-white/10 bg-white/5 p-4 flex-col">
<span class="material-symbols-outlined text-primary text-3xl">play_circle</span>
<div class="flex flex-col gap-1">
<h3 class="text-white text-base font-bold leading-tight">Nghe nhạc không quảng cáo</h3>
<p class="text-white/60 text-sm font-normal leading-normal">Tận hưởng âm nhạc một cách liền mạch không bị gián đoạn bởi quảng cáo.</p>
</div>
</div>
<div class="flex flex-1 gap-4 rounded-xl border border-white/10 bg-white/5 p-4 flex-col">
<span class="material-symbols-outlined text-primary text-3xl">high_quality</span>
<div class="flex flex-col gap-1">
<h3 class="text-white text-base font-bold leading-tight">Chất lượng âm thanh cao nhất</h3>
<p class="text-white/60 text-sm font-normal leading-normal">Trải nghiệm âm thanh lossless, chi tiết và sống động như trong phòng thu.</p>
</div>
</div>
<div class="flex flex-1 gap-4 rounded-xl border border-white/10 bg-white/5 p-4 flex-col">
<span class="material-symbols-outlined text-primary text-3xl">download</span>
<div class="flex flex-col gap-1">
<h3 class="text-white text-base font-bold leading-tight">Tải nhạc không giới hạn</h3>
<p class="text-white/60 text-sm font-normal leading-normal">Lưu trữ các bài hát, album và playlist yêu thích của bạn để nghe mọi lúc.</p>
</div>
</div>
<div class="flex flex-1 gap-4 rounded-xl border border-white/10 bg-white/5 p-4 flex-col">
<span class="material-symbols-outlined text-primary text-3xl">wifi_off</span>
<div class="flex flex-col gap-1">
<h3 class="text-white text-base font-bold leading-tight">Nghe nhạc offline</h3>
<p class="text-white/60 text-sm font-normal leading-normal">Nghe nhạc ngay cả khi không có kết nối internet, trên mọi thiết bị.</p>
</div>
</div>
</div>
</div>
<!-- SectionHeader for Pricing -->
<h2 class="text-white text-[22px] font-bold leading-tight tracking-[-0.015em] px-4 sm:px-0 pb-3 pt-10 sm:pt-16 text-center">Chọn gói VIP phù hợp với bạn</h2>
<!-- PricingCards -->
<section id="vip-packages" class="mt-20">
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 px-4 sm:px-0 py-6 items-stretch">
<div class="flex flex-1 flex-col h-full gap-6 rounded-xl border border-solid border-white/10 bg-white/5 p-6">
<div class="flex flex-col gap-1">
<h3 class="text-white text-lg font-bold leading-tight">Gói 1 Tháng</h3>
<p class="flex items-baseline gap-2 text-white">
<span class="text-white text-4xl font-black leading-tight tracking-[-0.033em]">59.000đ</span>
<span class="text-white/70 text-base font-bold leading-tight">/tháng</span>
</p>
</div>
<div class="flex flex-col gap-3">
<div class="text-sm font-normal leading-normal flex items-center gap-3 text-white/90">
<span class="material-symbols-outlined text-primary text-xl">check_circle</span> Nghe nhạc không quảng cáo
                            </div>
<div class="text-sm font-normal leading-normal flex items-center gap-3 text-white/90">
<span class="material-symbols-outlined text-primary text-xl">check_circle</span> Chất lượng âm thanh cao
                            </div>
<div class="text-sm font-normal leading-normal flex items-center gap-3 text-white/90">
<span class="material-symbols-outlined text-primary text-xl">check_circle</span> Tải nhạc offline
                            </div>
</div>
<a href="{{ route('user.payment', ['plan' => 'monthly']) }}" class="flex w-full mt-auto mt-2 cursor-pointer items-center justify-center overflow-hidden rounded-lg h-12 px-5 bg-white/10 text-white text-base font-bold leading-normal tracking-[0.015em] hover:bg-white/20 transition-colors">
Chọn gói
</a>
</div>
<div class="flex flex-1 flex-col gap-6 rounded-xl border-2 border-solid border-primary bg-primary/10 p-6 relative overflow-hidden items-stretch">
<div class="absolute top-0 h-full right-0 bg-primary text-white text-xs font-bold leading-normal tracking-[0.015em] px-8 py-1.5 translate-x-1/4 translate-y-1/2 rotate-45">Phổ biến</div>
<div class="flex flex-col gap-1">
<h3 class="text-white text-lg font-bold leading-tight">Gói 1 Năm</h3>
<p class="flex items-baseline gap-2 text-white">
<span class="text-white text-4xl font-black leading-tight tracking-[-0.033em]">100.000đ</span>
<span class="text-white/70 text-base font-bold leading-tight">/năm</span>
</p>
</div>
<div class="flex flex-col gap-3">
<div class="text-sm font-normal leading-normal flex items-center gap-3 text-white/90">
<span class="material-symbols-outlined text-primary text-xl">check_circle</span> Mọi quyền lợi của gói 1 tháng
                            </div>
<div class="text-sm font-normal leading-normal flex items-center gap-3 text-white/90">
<span class="material-symbols-outlined text-primary text-xl">check_circle</span> Tiết kiệm đến 2 tháng chi phí
                            </div>
</div>
<a href="{{ route('user.payment', ['plan' => 'yearly']) }}" class="flex w-full mt-auto mt-2 cursor-pointer items-center justify-center overflow-hidden rounded-lg h-12 px-5 bg-white/10 text-white text-base font-bold leading-normal tracking-[0.015em] hover:bg-white/20 transition-colors">
Nâng cấp ngay
</a>
</div>
</div>
</section>
<!-- Payment Methods -->
<div class="flex flex-col items-center gap-4 px-4 sm:px-0 pt-10 pb-16">
<p class="text-sm text-white/50">Phương thức thanh toán được chấp nhận</p>
<div class="flex items-center gap-6">
<img class="h-6 opacity-60" data-alt="Visa logo" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC9333ss02NvmmvO3hZsmkwa32JFzoF_Q4ic_c9b5XGuUwt83kaxzblkG4wUPu18noKbMHHR79TbZ8653ckhwku-HtmMVi5rxUg6FfUKXHLFk9Pl_iE30xCKbfcR67uuBU39RuKSyTKjGsCBXmW4m0Ey6SmPWoYVutYqp5xpjcsexydKIj3ySR5fSTitZt0OX6573GPOoet_BsaQoKIzqlY-jvyTUfbEB-1v_Skmp3FIbG4zRazDuQkhEuvofdkog5nVBVwUqtVC2Xd"/>
<img class="h-6 opacity-60" data-alt="Mastercard logo" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBd-wIr79V64msiWSjpBXTKYjIm2-j28t5LYBplfmg-PEdEIr8Y_H0yicJmK3yDqsNYrKyF3L5Xh-i5jhdVcoM6VQeK_P8Xn5AGjQGL5P14DATD9678RAsgE28LLt4gP-kbef1eTRG7ch52f9k1E9Qnqjy1IhJBlGGI6BvadezuIj7E3UrB8GcGvWCsagfQE3CyHNoVTCoz-9ayOoyx01nAf9Fn07Ct_K_guLyuMKdmi8Idc76O_TfdH9CyJ2dgy8Lsj_s0JGCeOFAj"/>
<img class="h-8 opacity-60" data-alt="Momo logo" src="https://lh3.googleusercontent.com/aida-public/AB6AXuA68qZ4LYNqCWJ2py8sFkdaVUCa3xnVRJMxEdXzjXZk_KZAnhLB7Q29HnFcPKXS0kfRf-fSYg0ia31vNG6rx2uJVbKObY-QQktuDNM3-Hav-jMnpYSeYFZ1hetfgGKdbM4Zm9zR63yC_-F3fkKZvwUfIswrdSqypWpotIMWZrZj-2dylnxT0rZ-hMuJwBbctG0L3q9w7sOQOIdA6xgS5141NRrY8n4yKKgWkoGqMYXgrffz3evcdzIGU940tQXAo16SCIjVaqC-OXXq"/>
</div>
</div>
</main>
</div>
</div>
</div>
@endsection