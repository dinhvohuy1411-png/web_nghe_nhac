@extends('layouts.app')

@section('title', 'Trang chủ')

@section('content')
<!DOCTYPE html>

<html class="dark" lang="vi"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Cài đặt tài khoản</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Spline+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
<script>
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "primary": "#7f13ec",
              "background-light": "#f7f6f8",
              "background-dark": "#191022",
            },
            fontFamily: {
              "display": ["Spline Sans", "sans-serif"]
            },
            borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
          },
        },
      }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings:
            'FILL' 0,
            'wght' 400,
            'GRAD' 0,
            'opsz' 24
        }
    </style>
</head>
<body class="font-display bg-background-light dark:bg-background-dark">
<div class="relative flex min-h-screen w-full flex-col">
<div class="flex flex-1">
<aside class="flex w-64 flex-col border-r border-slate-200/10 p-4">
<div class="flex flex-col gap-4">
<div class="flex items-center gap-3">
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" data-alt="User avatar placeholder" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuA_LXdQFt-os3puHtMZ2KD0IVpORgcGP0WJdgUG95wpkzuPMP2GztgZhgFFVkSba85dMdpantBVVCOw5vS1rb0fnlD6g3BSNXKQaiTukfG4OeSHEBsADz_OrUB-l1vY2tO6kz4zgbKL2xNksI6o2DKLXrsmJxlV8Cq0j9B1N-03DptNVOoUDL2Se0eUSE7d8rkHa75HNZrxqclC_d-TW9olYePT0OBZ-so6wVS4p0975rm9HA68yzxDQUZqXFS7t7bGHk_980nKPffL");'></div>
<div class="flex flex-col">
<h1 class="text-slate-900 dark:text-white text-base font-medium leading-normal">Olivia Rhye</h1>
<p class="text-slate-500 dark:text-slate-400 text-sm font-normal leading-normal">Xem hồ sơ</p>
</div>
</div>
<nav class="flex flex-col gap-1 mt-4">
<a class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/10 text-primary dark:bg-primary/20" href="#">
<span class="material-symbols-outlined text-2xl">person</span>
<p class="text-sm font-medium leading-normal">Hồ sơ</p>
</a>
<a class="flex items-center gap-3 px-3 py-2 text-slate-700 dark:text-slate-300 hover:bg-slate-200/50 dark:hover:bg-slate-800/50 rounded-lg" href="#">
<span class="material-symbols-outlined text-2xl">tune</span>
<p class="text-sm font-medium leading-normal">Sở thích &amp; Hiển thị</p>
</a>
<a class="flex items-center gap-3 px-3 py-2 text-slate-700 dark:text-slate-300 hover:bg-slate-200/50 dark:hover:bg-slate-800/50 rounded-lg" href="#">
<span class="material-symbols-outlined text-2xl">lock</span>
<p class="text-sm font-medium leading-normal">Bảo mật &amp; Đăng nhập</p>
</a>
<a class="flex items-center gap-3 px-3 py-2 text-slate-700 dark:text-slate-300 hover:bg-slate-200/50 dark:hover:bg-slate-800/50 rounded-lg" href="#">
<span class="material-symbols-outlined text-2xl">notifications</span>
<p class="text-sm font-medium leading-normal">Thông báo</p>
</a>
<a class="flex items-center gap-3 px-3 py-2 text-slate-700 dark:text-slate-300 hover:bg-slate-200/50 dark:hover:bg-slate-800/50 rounded-lg" href="#">
<span class="material-symbols-outlined text-2xl">credit_card</span>
<p class="text-sm font-medium leading-normal">Gói đăng ký</p>
</a>
</nav>
</div>
</aside>
<main class="flex-1 p-8">
<div class="mx-auto max-w-4xl">
<!-- Page Heading -->
<div class="flex flex-wrap justify-between gap-3 pb-8">
<div class="flex min-w-72 flex-col gap-2">
<p class="text-slate-900 dark:text-white text-3xl font-bold leading-tight">Hồ sơ</p>
<p class="text-slate-500 dark:text-slate-400 text-base font-normal leading-normal">Cập nhật ảnh và thông tin cá nhân của bạn tại đây.</p>
</div>
</div>
<!-- Profile Header -->
<div class="flex p-4 @container border-b border-slate-200/10 pb-8">
<div class="flex w-full flex-col gap-6 @[520px]:flex-row @[520px]:justify-between @[520px]:items-center">
<div class="flex items-center gap-5">
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full h-24 w-24" data-alt="User avatar placeholder" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCgas8otv8TgMDGipYuI0WVMqsaP_8fl6xqj6S1fbxSjpQIt2S30AheuOMgv6zsPFT2NgrezPOz4Yl4jZtZib0bE7NX24lh1Tf30OkW_EXb9jXfI95pD6eP7vXe1J5b_qb9-s-V5jhWPYlJYxrAhuAeeFsZ-prNCpgp7HHefDB8Wc-RUBPcajfIgoj_UJ8p4Ix8LBpix--bu4veZCXWZwpMdPXe5E0xWT5AiWBWXvCNEGP-69vZY-y8D9zjv9LR8KFge58_8WMYIm8p");'></div>
<div class="flex flex-col justify-center">
<p class="text-slate-900 dark:text-white text-xl font-bold leading-tight">Olivia Rhye</p>
<p class="text-slate-500 dark:text-slate-400 text-base font-normal leading-normal">@olivia</p>
</div>
</div>
<div class="flex items-center gap-3">
<button class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-slate-200 dark:bg-slate-800 text-slate-900 dark:text-white text-sm font-medium leading-normal w-full @[480px]:w-auto">
<span class="truncate">Xóa</span>
</button>
<button class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-white text-sm font-medium leading-normal w-full @[480px]:w-auto">
<span class="truncate">Tải ảnh lên</span>
</button>
</div>
</div>
</div>
<!-- Form Section -->
<form class="space-y-8 divide-y divide-slate-200/10 pt-8">
<!-- Profile Form -->
<div class="grid grid-cols-1 gap-y-6 sm:grid-cols-6 sm:gap-x-6">
<div class="sm:col-span-3">
<label class="flex flex-col flex-1">
<p class="text-slate-900 dark:text-white text-sm font-medium leading-normal pb-2">Tên hiển thị</p>
<input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary/50 border border-slate-300 dark:border-slate-700 bg-background-light dark:bg-background-dark h-11 placeholder:text-slate-400 dark:placeholder:text-slate-500 px-3 text-base font-normal leading-normal" value="Olivia Rhye"/>
</label>
</div>
<div class="sm:col-span-3">
<label class="flex flex-col flex-1">
<p class="text-slate-900 dark:text-white text-sm font-medium leading-normal pb-2">Tên người dùng</p>
<div class="relative">
<span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 dark:text-slate-500">@</span>
<input class="form-input pl-7 flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary/50 border border-slate-300 dark:border-slate-700 bg-background-light dark:bg-background-dark h-11 placeholder:text-slate-400 dark:placeholder:text-slate-500 px-3 text-base font-normal leading-normal" value="olivia"/>
</div>
</label>
</div>
<div class="sm:col-span-6">
<label class="flex flex-col flex-1">
<p class="text-slate-900 dark:text-white text-sm font-medium leading-normal pb-2">Email</p>
<input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary/50 border border-slate-300 dark:border-slate-700 bg-background-light dark:bg-background-dark h-11 placeholder:text-slate-400 dark:placeholder:text-slate-500 px-3 text-base font-normal leading-normal" readonly="" value="olivia@example.com"/>
</label>
</div>
<div class="sm:col-span-6">
<label class="flex flex-col flex-1">
<p class="text-slate-900 dark:text-white text-sm font-medium leading-normal pb-2">Mô tả ngắn</p>
<textarea class="form-textarea flex w-full min-w-0 flex-1 resize-y overflow-hidden rounded-lg text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary/50 border border-slate-300 dark:border-slate-700 bg-background-light dark:bg-background-dark min-h-24 placeholder:text-slate-400 dark:placeholder:text-slate-500 p-3 text-base font-normal leading-normal">Designer, music lover, and creator.</textarea>
</label>
</div>
</div>
<!-- Form Actions -->
<div class="flex justify-end gap-3 pt-8">
<button class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-slate-200 dark:bg-slate-800 text-slate-900 dark:text-white text-sm font-medium leading-normal" type="button">
<span class="truncate">Hủy</span>
</button>
<button class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-white text-sm font-medium leading-normal" type="submit">
<span class="truncate">Lưu thay đổi</span>
</button>
</div>
</form>
</div>
</main>
</div>
</div>
</body></html>    <!-- Thay thế ảnh bằng {{ asset() }} hoặc Vite -->
@endsection