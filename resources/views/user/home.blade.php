@extends('layouts.app')

@section('title', 'Trang chủ')

@section('content')

<div class="relative flex h-screen w-full flex-col overflow-hidden">
<div class="flex h-full w-full">
<!-- SideNavBar -->
<aside class="flex w-64 flex-col bg-background-light/50 dark:bg-background-dark/50 p-4 border-r border-gray-200/10 dark:border-gray-800/50">
<div class="flex flex-col gap-4">
<div class="flex items-center gap-3">
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" data-alt="MusicApp logo with a purple and blue gradient" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDzvCuKsqG1ImJOBgoctwWVkJpmz6K7OFOFz_uOigRzZPf_wN2L9N28DMWhHHQIng_BqsBHeT6hARBeH_hrY26hgUOX2NaO9a4dI2zsc9wvGhZYo_w6ZPnxBKfJI2LOEjfYkiou9AyS-VQsHdaSxnhhk7sNGZ6tlQbjOAo6MLY8e-mitOUFw68jw1WYtpzlRrscNG4PmHxlVUOlKpZixeLkZp_RL2DamIkbBZDu3AamCPOiiNfrO1BXjBJoqe8fT7ltrtM9b5fH3Rfw");'></div>
<h1 class="text-gray-900 dark:text-white text-base font-medium leading-normal">MusicApp</h1>
</div>
<nav class="flex flex-col gap-2">
<a class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/20 dark:bg-primary/20 text-primary dark:text-white" href="#">
<span class="material-symbols-outlined">home</span>
<p class="text-sm font-medium leading-normal">Trang chủ</p>
</a>
<a class="flex items-center gap-3 px-3 py-2 text-gray-500 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-white/10 rounded-lg" href="#">
<span class="material-symbols-outlined">explore</span>
<p class="text-sm font-medium leading-normal">Khám phá</p>
</a>
<a class="flex items-center gap-3 px-3 py-2 text-gray-500 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-white/10 rounded-lg" href="#">
<span class="material-symbols-outlined">library_music</span>
<p class="text-sm font-medium leading-normal">Thư viện</p>
</a>
<a class="flex items-center gap-3 px-3 py-2 text-gray-500 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-white/10 rounded-lg" href="{{ route('user.vip') }}">
<span class="vip-badge">Vip</span>
<p class="text-sm font-medium leading-normal">Nâng cấp VIP</p>
</a>
</nav>
</div>
<div class="flex flex-col gap-4 mt-auto">
<button class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-white text-sm font-bold leading-normal tracking-[0.015em] hover:bg-primary/90">
<span class="truncate">Tạo Playlist Mới</span>
</button>
<div class="flex flex-col gap-1">
<p class="text-gray-900 dark:text-white text-sm font-medium leading-normal px-3 py-2">Playlist của tôi</p>
<a class="flex items-center gap-3 px-3 py-2 text-gray-500 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-white/10 rounded-lg" href="#"><p class="text-sm font-medium leading-normal">Nhạc Pop</p></a>
<a class="flex items-center gap-3 px-3 py-2 text-gray-500 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-white/10 rounded-lg" href="#"><p class="text-sm font-medium leading-normal">Rock Ballads</p></a>
<a class="flex items-center gap-3 px-3 py-2 text-gray-500 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-white/10 rounded-lg" href="#"><p class="text-sm font-medium leading-normal">Nhạc Indie</p></a>
</div>
</div>
</aside>
<!-- Main Content -->
<main class="flex-1 overflow-y-auto">
<header class="sticky top-0 z-10 p-4 bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-sm">
    <div class="flex items-center justify-between">
        
        <!-- SearchBar -->
        <div class="px-4 py-3 max-w-lg w-full">
            <label class="flex flex-col min-w-40 h-12 w-full">
                <div class="flex w-full flex-1 items-stretch rounded-full h-full">
                    <div class="text-gray-500 dark:text-gray-400 flex border-none bg-gray-200 dark:bg-white/5 items-center justify-center pl-4 rounded-l-full border-r-0">
                        <span class="material-symbols-outlined">search</span>
                    </div>
                    <input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-full text-gray-900 dark:text-white focus:outline-0 focus:ring-2 focus:ring-primary/50 border-none bg-gray-200 dark:bg-white/5 focus:border-none h-full placeholder:text-gray-500 dark:placeholder:text-gray-400 px-4 rounded-l-none border-l-0 pl-2 text-base font-normal leading-normal" 
                           placeholder="Tìm kiếm bài hát, nghệ sĩ, hoặc album" />
                </div>
            </label>
        </div>

        <!-- Login / Register buttons -->
    @auth
<div x-data="{ open: false }" class="relative pr-6">
    <!-- Avatar + tên -->
    <button @click="open = !open" 
            class="flex items-center gap-3 px-3 py-2 bg-gray-200 dark:bg-white/10 rounded-lg hover:bg-gray-300 dark:hover:bg-white/20 transition">
        <div class="w-9 h-9 rounded-full bg-center bg-cover"
             style='background-image: url("https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}");'>
        </div>
        <span class="text-gray-900 dark:text-white text-sm font-medium">
            {{ Auth::user()->name }}
        </span>
        <span class="material-symbols-outlined text-gray-700 dark:text-gray-300">expand_more</span>
    </button>

    <!-- Dropdown -->
    <div x-show="open" @click.away="open = false"
         class="absolute right-0 mt-2 w-44 bg-white dark:bg-gray-800 shadow-lg rounded-lg py-2 z-50">
        
        <a href="/profile"
           class="flex items-center gap-2 px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">
            <span class="material-symbols-outlined">person</span>
            Hồ sơ của tôi
        </a>

        <a href="/settings"
           class="flex items-center gap-2 px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">
            <span class="material-symbols-outlined">settings</span>
            Cài đặt
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="flex items-center w-full gap-2 px-4 py-2 text-left text-red-600 hover:bg-gray-100 dark:hover:bg-gray-700">
                <span class="material-symbols-outlined">logout</span>
                Đăng xuất
            </button>
        </form>
    </div>
</div>
@endauth

@guest
<div class="flex items-center gap-3 pr-6">
    <a href="{{ route('login') }}"
       class="px-4 py-2 rounded-lg text-sm font-medium bg-gray-200 dark:bg-white/10 text-gray-900 dark:text-white hover:bg-gray-300 dark:hover:bg-white/20 transition">
        Đăng nhập
    </a>
    <a href="{{ route('user.register.post') }}"
       class="px-4 py-2 rounded-lg text-sm font-medium bg-primary text-white hover:bg-primary/90 transition">
        Đăng ký
    </a>
</div>
@endguest

    </div>
</header>

<div class="p-4 sm:p-6 lg:p-8 space-y-8">
<!-- Carousel -->
<section>
<div class="flex overflow-y-auto [-ms-scrollbar-style:none] [scrollbar-width:none] [&amp;::-webkit-scrollbar]:hidden">
<div class="flex items-stretch p-4 gap-6">
<div class="flex h-full flex-1 flex-col gap-4 rounded-xl min-w-72">
<div class="w-full bg-center bg-no-repeat aspect-video bg-cover rounded-xl flex flex-col" data-alt="Abstract image of colorful sound waves" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCP7hiqg4etwn3n1AMnjZIHgbhnrTx07d-ZD81Cf-BDzR6KnDKeqH_dOmQt05BEH2WHxEO_fSASCz2-SOAZDE4EGzMqm32FwQvB6izKQwiGociBPM2VxCWmCmTYYTPI59hVxlSDPHSTU54UN5mSk3kKlXEhZD3rxV_1sPqu7Uy35aPhlfK1D2mkRw-yBL0cv45RsPJUBltzLfroa1p4x6E6VIWZ05FJo9gaHf-zo4rDhDN0MGsbpzxj2wh5Kr4r6Vnq-iYQkQ4zNAaE");'></div>
<div>
<p class="text-gray-900 dark:text-white text-base font-medium leading-normal">Playlist Nổi Bật Tuần Này</p>
<p class="text-gray-500 dark:text-gray-400 text-sm font-normal leading-normal">Tuyển tập những bài hát hay nhất.</p>
</div>
</div>
<div class="flex h-full flex-1 flex-col gap-4 rounded-xl min-w-72">
<div class="w-full bg-center bg-no-repeat aspect-video bg-cover rounded-xl flex flex-col" data-alt="Album art for a new release, showing a silhouette against a sunset" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuA9f9WuasTkP1JhdJWI_040tTBvh0_KA2VfZzkww0WLSK7FaQjvWYimTwrikD5fcPf3tjLfdMRrVlx0d7O7-IA3c0EDQvJyG7rVfiALuhkkHHPPqN6ytZodsazoGmi4YTFGh7nouj45M05r_-vkalq0YILJ9tLSdarnLgUnbZxBwhhBsxi7hTTrWPjTIUpnc-nq3bTE3zZurgx0TUNzv-6oqw-HLt80DlFYKg5lXbl-J2QQnwKxD9_pkFw2HJKGvn8-8SJFOMrkUbSN");'></div>
<div>
<p class="text-gray-900 dark:text-white text-base font-medium leading-normal">Album Mới Nhất</p>
<p class="text-gray-500 dark:text-gray-400 text-sm font-normal leading-normal">Nghệ sĩ A</p>
</div>
</div>
<div class="flex h-full flex-1 flex-col gap-4 rounded-xl min-w-72">
<div class="w-full bg-center bg-no-repeat aspect-video bg-cover rounded-xl flex flex-col" data-alt="Graphic for Top Hits 2024 with vibrant colors and bold text" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAVrKJX1cp91T8WS4PlcgGAZ1Goc29D_-NSzyhCT13ekYNwBh0fjE-2qc3qMzXd3lDuOWGeDCbGPVhkOPcQL5MDPemMGq99PDNHCS-74jSaPQWn-Hx5PwYs6kpQC2B5NiiIJKRMFM4Vv2Vy9wsqPLbMIaQQhmWP49hSA-Af8d1nN6FZvuapbf6ar15azbF6hgHiz3E-sLxaVXg498qz1lZi2zqKQWxqiQKsPEnuiSsYk6XAbZrtPkirUiOInM9ZF_C2uUitL58PevRX");'></div>
<div>
<p class="text-gray-900 dark:text-white text-base font-medium leading-normal">Top Hits 2024</p>
<p class="text-gray-500 dark:text-gray-400 text-sm font-normal leading-normal">Nghe ngay những bài hát hot nhất.</p>
</div>
</div>
</div>
</div>
</section>
<!-- Section: Nhạc nổi bật -->
<section>
<h2 class="text-gray-900 dark:text-white text-[22px] font-bold leading-tight tracking-[-0.015em] px-4 pb-3 pt-5">Nhạc Nổi Bật</h2>
<div class="grid grid-cols-[repeat(auto-fit,minmax(158px,1fr))] gap-5 p-4">
<div class="flex flex-col gap-3 pb-3 group cursor-pointer">
<div class="relative w-full">
<div class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-xl transition-transform duration-300 group-hover:scale-105" data-alt="Album art for song 'Echoes in Rain'" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCr5GVdIFdrg0dwOWM-03UwjFZ0swnj2fuOQACz7kOtbNhge7d5n54I9JmR3aW-b5Day8290YNCQcTqbTYN9Hr9Evsgagj26Vy84_pUV9S66oO0kbjMrjdwhCjLlTfHsD9iy3u054EWii-6tXZdQrqw246qoX2xp3Qig3P6lgxTRMETf6bGz-ScEKT01mlZNubuMwEyZQhb0d6O957lFSOoMMcuZFfl23ogQU_U0HdENKoCHTHQAXrYVMu48exWicWylutLtjENz3aN");'></div>
<button class="absolute bottom-2 right-2 bg-primary text-white rounded-full h-10 w-10 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 transform group-hover:translate-y-0 translate-y-2">
<span class="material-symbols-outlined">play_arrow</span>
</button>
</div>
<div>
<p class="text-gray-900 dark:text-white text-base font-medium leading-normal">Echoes in Rain</p>
<p class="text-gray-500 dark:text-gray-400 text-sm font-normal leading-normal">Aurora</p>
</div>
</div>
<div class="flex flex-col gap-3 pb-3 group cursor-pointer">
<div class="relative w-full">
<div class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-xl transition-transform duration-300 group-hover:scale-105" data-alt="Album art for album 'Starlight'" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDIxesXp-w2GGQSOtcyHvMP0v39SBX6nr7Cc069snN5uzortfRhh8i94vuwS1SFK98_H1uNHYdYAM-P6OOF9oTC9QOM0ZKQ0AG6dDezjABiprK44Hkz1M2AgKIxiPLkNZyx3B6H3NzbVFN3oOY8T1Qfl2gNy1IBvuNR52nu5-aiqSylXviLqH8ruBS0vVxkKzLSzUj2tQ4VSAkwCtlKbsnehrzdCDUN2mtvMNQ3j7kqK_jdPWL0FVafO_Lc5OhnCc-4hYatn9h0WMTM");'></div>
<button class="absolute bottom-2 right-2 bg-primary text-white rounded-full h-10 w-10 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 transform group-hover:translate-y-0 translate-y-2">
<span class="material-symbols-outlined">play_arrow</span>
</button>
</div>
<div>
<p class="text-gray-900 dark:text-white text-base font-medium leading-normal">Starlight</p>
<p class="text-gray-500 dark:text-gray-400 text-sm font-normal leading-normal">Helios</p>
</div>
</div>
<div class="flex flex-col gap-3 pb-3 group cursor-pointer">
<div class="relative w-full">
<div class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-xl transition-transform duration-300 group-hover:scale-105" data-alt="Album art for song 'Midnight City'" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuA380ysLKX7thMkpMyAX5lJAXM6hqH33UfNBiHBqYeWdacQ4G6LaEEr0B9hURXKjw9XDWdqJU9DEEJ7-cRmBo1e3ioN36R-d1Aki8QDwl3Ds73Hwd70WxqQcxLlt8Bdl5fNccQOHi8xvDPDvBWkRiMjp2iKr9qaQfhoIHngsFbGRp1nxP2G2lQrF6GtlngwHJyezifqW87Fm3tDLeab8xclxgYtKmGbiTKQK6ZqLDywEgCDsrVXtk6e2uDZu1dQHL93bEaLLf_nKSax");'></div>
<button class="absolute bottom-2 right-2 bg-primary text-white rounded-full h-10 w-10 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 transform group-hover:translate-y-0 translate-y-2">
<span class="material-symbols-outlined">play_arrow</span>
</button>
</div>
<div>
<p class="text-gray-900 dark:text-white text-base font-medium leading-normal">Midnight City</p>
<p class="text-gray-500 dark:text-gray-400 text-sm font-normal leading-normal">M83</p>
</div>
</div>
<div class="flex flex-col gap-3 pb-3 group cursor-pointer">
<div class="relative w-full">
<div class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-xl transition-transform duration-300 group-hover:scale-105" data-alt="Album art for 'Lost Tapes'" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBHYLxMV8qeUja0wyHaPi_QPZu5u9i91A4dWfTSjGGjaDUT6Y6X2sZY9i1Uwu0pMH47sXhDFtLM37tzGjRdkdkXazbIhh0UeB2-DWg5hr3FSTQF-M6PXh0q91qCX1WZWqSX3718WkCzXP9hIVSHaNpGBGVLVIYlza4gYEZIMdiqB9Fjev9uAPO5hcnMDUW_R8bRnWuhTgcUGEgBXadeyYd5oFcwW8RiLWS2XiUcRHCWL9eRNch84h7vGDuvJv4chEioJGh_yJ3fOHjX");'></div>
<button class="absolute bottom-2 right-2 bg-primary text-white rounded-full h-10 w-10 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 transform group-hover:translate-y-0 translate-y-2">
<span class="material-symbols-outlined">play_arrow</span>
</button>
</div>
<div>
<p class="text-gray-900 dark:text-white text-base font-medium leading-normal">Lost Tapes</p>
<p class="text-gray-500 dark:text-gray-400 text-sm font-normal leading-normal">Synthwave Collective</p>
</div>
</div>
<div class="flex flex-col gap-3 pb-3 group cursor-pointer">
<div class="relative w-full">
<div class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-xl transition-transform duration-300 group-hover:scale-105" data-alt="Album art for 'Ocean Drive'" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAGuNDvmgGGshsVEagkTIx7iUj4gAz3NebqoIDvcgIw9dSx26OUBWk3bdqYzGQIpzzetf0b_Ox8u7z4YXVMaBGo-Tn-4MZypQwNFnt2sWy1YHR02DLivodVubpdSRTDkICD_mAKk9LG0WtYun19DdR9XnQkVTXCOHSfQTnkG0VnQmhD6xTXvHuZJr67fklQUl-0jixJDhJL0mE2OjFuGKrIlKe6n-GJwVfhtzXOrLtAxKyLODeAe2fi10VjWFbKKkAkCjTAJUKsZlzp");'></div>
<button class="absolute bottom-2 right-2 bg-primary text-white rounded-full h-10 w-10 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 transform group-hover:translate-y-0 translate-y-2">
<span class="material-symbols-outlined">play_arrow</span>
</button>
</div>
<div>
<p class="text-gray-900 dark:text-white text-base font-medium leading-normal">Ocean Drive</p>
<p class="text-gray-500 dark:text-gray-400 text-sm font-normal leading-normal">RetroWave</p>
</div>
</div>
</div>
</section>
<!-- Section: Nghệ sĩ phổ biến -->
<section>
<h2 class="text-gray-900 dark:text-white text-[22px] font-bold leading-tight tracking-[-0.015em] px-4 pb-3 pt-5">Nghệ Sĩ Phổ Biến</h2>
<div class="grid grid-cols-[repeat(auto-fit,minmax(158px,1fr))] gap-5 p-4">
<div class="flex flex-col items-center gap-3 pb-3 cursor-pointer group">
<div class="w-32 h-32 bg-center bg-no-repeat bg-cover rounded-full transition-transform duration-300 group-hover:scale-105" data-alt="Portrait of artist Lana Del Rey" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDfe7cR2eampCG1j1eycAEyNrL-fZyfKj2mZFv_si3aCKTZXYWL135akyu9Z3XyZDhxQOCrgtTogyO6zQ5ydfCHzDnIgjGel0cHg4EQK7GAbkbDaokRMqbhmxevRuGFiPgAsxez3FuU2zK_vq8B_GM09wzH1pUq9Vwax88IW84vlmpLoNDXVQvBYffypjLXYlPDhe3XEfvxPT7cZCDmA73zqSmDsPBSHzpycyKVvn-I-e7OCkHXs_3UuOpwmdkyjRMx8PoK3zJ_T_MM");'></div>
<p class="text-gray-900 dark:text-white text-base font-medium leading-normal">Lana Del Rey</p>
</div>
<div class="flex flex-col items-center gap-3 pb-3 cursor-pointer group">
<div class="w-32 h-32 bg-center bg-no-repeat bg-cover rounded-full transition-transform duration-300 group-hover:scale-105" data-alt="Portrait of artist The Weeknd" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBstl43q1eJaTOAyFL9BmDnHTqNLKSfOd0Vh2qVZ2UiGuGO8bI8YJD5w5y-IYCbxadhHfVCK9dNs1SXPpSq7RzP-7JnACKDMgOE75bSMyi0FmFS0riGbVqChYLdQEl4sABCQmh0KTFy77d3b2VbYlDGw95H99gFkCHLhIIc2TzjITOfx4ydD3sm3THqgCxttn3NkNlV3zWATl3b5bweHnv4R6PqILN9lXaIHO2TnoOIxigsF0td0Md9ElOyvylY1yi-7pdcNHDnCTyp");'></div>
<p class="text-gray-900 dark:text-white text-base font-medium leading-normal">The Weeknd</p>
</div>
<div class="flex flex-col items-center gap-3 pb-3 cursor-pointer group">
<div class="w-32 h-32 bg-center bg-no-repeat bg-cover rounded-full transition-transform duration-300 group-hover:scale-105" data-alt="Portrait of artist Taylor Swift" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuD8BjT40bQxrJ90T6hxcyYikmHEgC_2xRC-9Fh_mLapK--4zaDrUse9oURjvbQLJpuFIITTUXaVtPLbiOF29okDx5owT7vlyi4GO0Eg5-lOWBHxTz522kcS_37GNfrgrhz_MCoval80U6Q5QaYoRORzXut0RmDtlzrX_cNqebMzXDydsBtnlHeK5atgrQMtqLA-r4H7rVrLXDi_Nq3NSPPhfrxjrPuD1N2qttQRAJXrTkGhrvoUP7HB2vhVIdqkCU1zfyWjvGC4krRK");'></div>
<p class="text-gray-900 dark:text-white text-base font-medium leading-normal">Taylor Swift</p>
</div>
<div class="flex flex-col items-center gap-3 pb-3 cursor-pointer group">
<div class="w-32 h-32 bg-center bg-no-repeat bg-cover rounded-full transition-transform duration-300 group-hover:scale-105" data-alt="Portrait of artist Billie Eilish" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDbIwx0wuwAUzu9NuTU2brh3nJPFrZ3-eoxK17ME4Uk1KtxoM8nU2buobxhme4D0NzaxR8FNeQSwDW0tsAIJviWkDSxB0OWuaVZVClj0AhZKBFYtFp7bt0NAcN7axOTDZfoEBf0ho9fusYqaYHB9gxrNHdhnJ-DFcURiACsYAsK0amJF7zZnkjRu8GBB0lzzNbg5viaB2z6Pwb5B-OMltS87qV6418MxS0GbNjGeH7LOxpxa7l5kZAAx8Xrq4Kt_B5Kg6Hs6C0rkEqR");'></div>
<p class="text-gray-900 dark:text-white text-base font-medium leading-normal">Billie Eilish</p>
</div>
<div class="flex flex-col items-center gap-3 pb-3 cursor-pointer group">
<div class="w-32 h-32 bg-center bg-no-repeat bg-cover rounded-full transition-transform duration-300 group-hover:scale-105" data-alt="Portrait of artist Harry Styles" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDJZOYWpBhQEet-aT1Hqt3DV-Hflt26qSdUifZSPnjFda-A3zA1Ca3wuyurHhOYrIsiAhuRy9zyRnJhpa2C9ChLalrNQV6ZIloupOM_jXxqinuK2vLw1Li1lzcblR9xuZMvRq05kHqcmiSCUzdJmVjbip10gRxluFcgw4J4VrCcimpJIe4NrzNAHeLrO_85Z1pw-wHujYTaz5lntD4yPCl3zVxsOQfcNzWr2Sv2Yo5QaqnWVkY88SUJ60GrgyiEjeOH968zuXPjPb1P");'></div>
<p class="text-gray-900 dark:text-white text-base font-medium leading-normal">Harry Styles</p>
</div>
</div>
</section>
</div>
</main>
</div>
<!-- Music Player Bar -->
<footer class="flex items-center w-full h-24 bg-background-light/90 dark:bg-background-dark/90 border-t border-gray-200/10 dark:border-gray-800/50 backdrop-blur-sm p-4 z-20">
<div class="flex items-center gap-4 w-1/4">
<div class="w-14 h-14 bg-center bg-no-repeat aspect-square bg-cover rounded-lg" data-alt="Album art for currently playing song 'Midnight City'" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAHEJubPKjj0fBq9juKDf0fEBQsv6_ZQc25BTdRp8tubrswqHjpSCsIPgZ3G3Wj_iT_XdRrHlxZrGmzkBxhjdvtxH6Lqv7uheFyrFK4wagu3O74Tn7BhsUlKk-Qajn95gr9_j8hnFY7FjuEf8Tfydp2ss9sqIEYC7c9_CtIVmJGrzZIErwfNzBn0SoJhJxXRbbMhEwXHDIFNOuO4KXR8vTcH7Sfa3A1W6fBpN6XSskmGWHDK43fmtYiAUDblfq__G_DG7CvZLLl_NQ_");'></div>
<div>
<p class="text-gray-900 dark:text-white font-medium">Midnight City</p>
<p class="text-gray-500 dark:text-gray-400 text-sm">M83</p>
</div>
</div>
<div class="flex flex-col items-center justify-center gap-2 w-1/2">
<div class="flex items-center gap-4">
<button class="text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white"><span class="material-symbols-outlined">shuffle</span></button>
<button class="text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white"><span class="material-symbols-outlined text-4xl">skip_previous</span></button>
<button class="bg-primary text-white rounded-full h-12 w-12 flex items-center justify-center"><span class="material-symbols-outlined text-4xl">pause</span></button>
<button class="text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white"><span class="material-symbols-outlined text-4xl">skip_next</span></button>
<button class="text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white"><span class="material-symbols-outlined">repeat</span></button>
</div>
<div class="flex items-center gap-2 w-full max-w-md">
<span class="text-xs text-gray-500 dark:text-gray-400">1:34</span>
<div class="w-full bg-gray-300 dark:bg-gray-700 rounded-full h-1">
<div class="bg-primary h-1 rounded-full" style="width: 45%"></div>
</div>
<span class="text-xs text-gray-500 dark:text-gray-400">3:58</span>
</div>
</div>
<div class="flex items-center justify-end gap-2 w-1/4">
<span class="material-symbols-outlined text-gray-500 dark:text-gray-400">volume_up</span>
<div class="w-24 bg-gray-300 dark:bg-gray-700 rounded-full h-1">
<div class="bg-primary h-1 rounded-full" style="width: 70%"></div>
</div>
</div>
</footer>
</div>

@endsection