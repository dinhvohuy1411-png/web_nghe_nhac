@extends('layouts.app')

@section('title', 'Trang chủ')

@section('content')
<!DOCTYPE html>

<html class="dark" lang="vi"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Trình phát nhạc</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Spline+Sans:wght@400;500;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
<script id="tailwind-config">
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
              "display": ["Spline Sans"]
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
<body class="font-display bg-background-light dark:bg-background-dark text-white">
<div class="flex h-screen w-full flex-col">
<div class="flex flex-1 overflow-hidden">
<!-- SideNavBar -->
<aside class="hidden w-64 flex-shrink-0 bg-background-light dark:bg-background-dark/50 p-4 md:flex md:flex-col">
<div class="flex flex-col gap-4">
<div class="flex items-center gap-3">
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" data-alt="User profile picture" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCnK33BGfnhkF7J4xJKQqd_xMrPniMtb9qlwEjW6TDxsgdDJCZLI_UlaqT95SLM6dytIKhbeAzABTtWfXmv1pJwP7VLdVK26zm6a6mX_HmeWh6jvWVMavkGzdEKQEuCk6Ybl_Wk7dgAbYghJVmNmfngldamCkVA93hvB9OTbC5lxhtgW41MzId3kTFOu6tL0giG9wZRYDmN6u7tRz1kK48hDaFojCRy_49KfZHLrhP8Z2P8EC-5lE43UYR8PYnR5HdwnSioGl3w7sQi");'></div>
<div class="flex flex-col">
<h1 class="text-white text-base font-medium leading-normal">Tên Người Dùng</h1>
<p class="text-[#ab9db9] text-sm font-normal leading-normal hover:text-white cursor-pointer">Xem hồ sơ</p>
</div>
</div>
<div class="flex flex-col gap-2 pt-4">
<div class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/20 cursor-pointer">
<span class="material-symbols-outlined text-white">home</span>
<p class="text-white text-sm font-medium leading-normal">Trang chủ</p>
</div>
<div class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-white/10 cursor-pointer">
<span class="material-symbols-outlined text-white">search</span>
<p class="text-white text-sm font-medium leading-normal">Tìm kiếm</p>
</div>
<div class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-white/10 cursor-pointer">
<span class="material-symbols-outlined text-white">photo_library</span>
<p class="text-white text-sm font-medium leading-normal">Thư viện</p>
</div>
<div class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-white/10 cursor-pointer">
<span class="material-symbols-outlined text-white">queue_music</span>
<p class="text-white text-sm font-medium leading-normal">Danh sách phát</p>
</div>
</div>
</div>
<button class="mt-auto flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-white text-sm font-bold leading-normal tracking-[0.015em] hover:bg-primary/90">
<span class="truncate">Nâng cấp</span>
</button>
</aside>
<!-- Main Content -->
<main class="flex-1 overflow-y-auto p-6 lg:p-8">
<div class="flex flex-col lg:flex-row gap-8 h-full">
<!-- Main Player Area -->
<div class="flex flex-[2] flex-col items-center justify-center text-center gap-6">
<div class="w-full max-w-md shadow-2xl shadow-primary/20">
<div class="w-full bg-center bg-no-repeat bg-cover aspect-square rounded-xl flex-1" data-alt="Album art for the song 'Vivid Dreams'" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuD1iyMaKhQ3sTfR1B-r41vVRcSIzKatOriEdXDKh3fxCw0efTjdnSzpSKszi2ORnoDf0Ts-ZNvKkTxvrpewGeM2oGLI2AzQVUsCFFAl3XtJaCnvcjEkbcmUqtyzOmh0yc0DAz5M9zbj1DVf17lQzgVYql5WWmpIKVQ5wGjWHaJRR1ZbhhfooTAtOYKj1jEaJ4Urxa1OAd6D2akYLZ15Fr09qt8ctOd17QDwVrz33T8RU6kIp92K5PW6Hthm-V7zw86qsDsaT6nzP5oR");'></div>
</div>
<div class="flex flex-col items-center">
<h1 class="text-white tracking-light text-2xl md:text-4xl font-bold leading-tight">Vivid Dreams</h1>
<p class="text-white/70 text-base md:text-lg font-normal leading-normal pt-2">Luna Echo</p>
</div>
<div class="flex justify-center items-center gap-4">
<button class="p-3 text-white/70 hover:text-white transition-colors">
<span class="material-symbols-outlined text-4xl">skip_previous</span>
</button>
<button class="p-4 rounded-full bg-primary text-white hover:bg-primary/90 transition-colors">
<span class="material-symbols-outlined text-5xl">pause</span>
</button>
<button class="p-3 text-white/70 hover:text-white transition-colors">
<span class="material-symbols-outlined text-4xl">skip_next</span>
</button>
</div>
</div>
<!-- Playback Queue -->
<aside class="flex flex-1 flex-col bg-background-dark/50 rounded-xl p-4 min-h-[300px] lg:min-h-0">
<h2 class="text-lg font-bold text-white px-2 pb-4">Đang phát tiếp theo</h2>
<div class="flex flex-col gap-2 overflow-y-auto">
<!-- Queue Item 1 -->
<div class="flex items-center gap-4 p-2 rounded-lg bg-primary/20">
<div class="w-12 h-12 bg-center bg-no-repeat bg-cover rounded-md flex-shrink-0" data-alt="Album art for 'Starlight'" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAriFX8g1eezafpS66WDsUnY7ppVCAZq8L7irSut7InaQ_JhHhUyel209ivT_evUgF_c4tlyDDQ-Xi4VNJECeAh5oGzmO4oum-boLfd4LFQrY7KIzic_cvZ5zkYL1acIBP2Ff15J4gAksYDz0eOuzqU7PNA5LIkmKU0TeRG-O8gir4cs73_jcX2azFcwEW6i-t9FrtReLMgqdeGU4_DU94GR4vAf1Ii-4zKMrWNwhlRiNt7yvh3E-TS5DN1qG0NpxaTOqOpPryu1VnG");'></div>
<div class="flex-1 overflow-hidden">
<p class="font-medium text-white truncate">Starlight</p>
<p class="text-sm text-white/70 truncate">Orionis</p>
</div>
<p class="text-sm text-white/70">3:45</p>
</div>
<!-- Queue Item 2 -->
<div class="flex items-center gap-4 p-2 rounded-lg hover:bg-white/10 cursor-pointer">
<div class="w-12 h-12 bg-center bg-no-repeat bg-cover rounded-md flex-shrink-0" data-alt="Album art for 'Ocean Drive'" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAzBrmuppyuJ6LpAxJL7ow7rZAKj89RbZu85MGfHyNzYCZTvXkeEZNty0w3GXnMxDkJ-0S33sN6cos6_rjFaNcPuNwlWpfKHhEFjNTuRbR6xRuyWYHCUmrebMaQOpyKHBJL5fVnoojv5y8UQw-bul0VFTCLFRKDbsFB1VzYTBpI1tS6luzPP9X1NhAf1Im-XKeExEBcL5ZyclZH8fGpe9BEoG58-TVYaNQeHznNEAzk4m_2OadCqUh7f9Om_8BfGqCEnbNFfKDXnCmI");'></div>
<div class="flex-1 overflow-hidden">
<p class="font-medium text-white truncate">Ocean Drive</p>
<p class="text-sm text-white/70 truncate">The Voyagers</p>
</div>
<p class="text-sm text-white/70">4:12</p>
</div>
<!-- Queue Item 3 -->
<div class="flex items-center gap-4 p-2 rounded-lg hover:bg-white/10 cursor-pointer">
<div class="w-12 h-12 bg-center bg-no-repeat bg-cover rounded-md flex-shrink-0" data-alt="Album art for 'Midnight City'" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuB3gZp4hWBiTUfnvPgAWWEDfVtYH5jTh3Ndbarg2vS81MYL_-qsUaGfUNIL-8eU5n0x3VRZ9lBywz5Guae4JJicLz1spmfGK7RJ5b458bIuHXGIxqhVnjzj526j1iLKjFRXOdVPheycUh55zPyk7gop4JrIAYmk4Ho7iENvzLfO_88fB2Rxx4uP1nkjd89QYqWWTQDj7VnH2-iM4f2WphuZfxBp70Ei9BcjFz73a7pV7doeQu7IZGNj7WxCuICHDQ6fNrWP92NuFe_E");'></div>
<div class="flex-1 overflow-hidden">
<p class="font-medium text-white truncate">Midnight City</p>
<p class="text-sm text-white/70 truncate">Neon Dreams</p>
</div>
<p class="text-sm text-white/70">3:58</p>
</div>
<!-- Empty State Example -->
<!-- 
                            <div class="flex flex-col items-center justify-center h-full text-center text-white/50 p-6">
                                <span class="material-symbols-outlined text-5xl">queue_music</span>
                                <p class="mt-2 text-sm">Hàng đợi phát trống</p>
                                <p class="text-xs">Hãy thêm bài hát vào hàng đợi</p>
                            </div>
                            -->
</div>
</aside>
</div>
</main>
</div>
<!-- Footer Player -->
<footer class="flex-shrink-0 w-full bg-background-dark/80 backdrop-blur-md border-t border-white/10 px-4 py-3">
<div class="grid grid-cols-3 items-center gap-4">
<!-- Song Info -->
<div class="flex items-center gap-3">
<div class="w-14 h-14 bg-center bg-no-repeat bg-cover rounded-md flex-shrink-0" data-alt="Album art for 'Vivid Dreams'" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCd6D0BrYuG-IM1AJYxkZ04yutCxOm9iWvV6YGevTPI79Q8jITYZ4-HF4FD5lamGF4FwK_-tn_uefhejuWXeOZdF9ojcZlUs_B1l_DVoBc4LqeAh1B4lCjbpVx4ThcU6K782ZdKT8-TAlD8xmDusjJYpxCsCsrrsD-jhh2BL6RvYR-d3B2MOULcMGy3AnHkT-6VMQ-BCTPzQt-mmOdeoFKD-01xaNapxM35wANUuGGwGEX-QZ4lSZdk1REO0ScPylvb2o_VnzLtiPV1");'></div>
<div class="hidden sm:block">
<p class="font-medium text-white truncate">Vivid Dreams</p>
<p class="text-sm text-white/70 truncate">Luna Echo</p>
</div>
<button class="p-2 text-white/70 hover:text-primary">
<span class="material-symbols-outlined">favorite</span>
</button>
</div>
<!-- Main Controls & Progress Bar -->
<div class="flex flex-col items-center gap-2">
<div class="flex items-center gap-4">
<button class="p-1 text-white/70 hover:text-white transition-colors">
<span class="material-symbols-outlined text-2xl">shuffle</span>
</button>
<button class="p-1 text-white/70 hover:text-white transition-colors">
<span class="material-symbols-outlined text-2xl">skip_previous</span>
</button>
<button class="p-2 rounded-full bg-white text-background-dark hover:scale-105 transition-transform">
<span class="material-symbols-outlined text-3xl">pause</span>
</button>
<button class="p-1 text-white/70 hover:text-white transition-colors">
<span class="material-symbols-outlined text-2xl">skip_next</span>
</button>
<button class="p-1 text-primary hover:text-primary/80 transition-colors">
<span class="material-symbols-outlined text-2xl">repeat_one</span>
</button>
</div>
<div class="flex items-center gap-2 w-full max-w-xl">
<span class="text-xs text-white/70">1:21</span>
<div class="w-full h-1 bg-white/20 rounded-full group">
<div class="h-full bg-primary rounded-full w-1/3 group-hover:bg-primary/80"></div>
</div>
<span class="text-xs text-white/70">3:56</span>
</div>
</div>
<!-- Volume Control -->
<div class="flex items-center justify-end gap-2">
<button class="p-2 text-white/70 hover:text-white transition-colors">
<span class="material-symbols-outlined">volume_up</span>
</button>
<div class="w-24 h-1 bg-white/20 rounded-full group">
<div class="h-full bg-white rounded-full w-3/4 group-hover:bg-primary"></div>
</div>
</div>
</div>
</footer>
</div>
</body></html>
@endsection