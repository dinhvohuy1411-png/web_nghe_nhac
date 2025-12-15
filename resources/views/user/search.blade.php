@extends('layouts.app')

@section('title', 'Trang chủ')

@section('content')
<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Music Search</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Spline+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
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
<div class="relative flex h-auto min-h-screen w-full flex-col">
<div class="flex h-full grow flex-row">
<!-- SideNavBar -->
<aside class="flex w-64 flex-col gap-8 bg-background-light dark:bg-[#141118] p-4 text-white">
<div class="flex flex-col gap-4">
<div class="flex items-center gap-3">
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" data-alt="User avatar of a man with short brown hair" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuA-CUv9ikEvdd8SPASdohDwKZieApyosk4PQR3z2OsW479MXoC75V8Dx_WJyoxxD3vCaQ8cGMs8wm1TG_kjIMQHQUb7f-5fLd82Wvkkj-qI7sLotcAkqvXqjgwzK36wFBn7B84i6rYBheXbgv1q9iwzioFZPh-YanGt6bN0SvyPOyFVlCqv-kIMNL6m9dyx7LjiAnNMY-Wz2d6cF-lEZs7soYuVYMOZE_nl4dBX36ZQUg01fSw_yuZ7gZnFVeQ6aQS9OZJ1EwJqy7kR");'></div>
<div class="flex flex-col">
<h1 class="text-slate-800 dark:text-white text-base font-medium leading-normal">David Miller</h1>
<p class="text-slate-500 dark:text-[#ab9db9] text-sm font-normal leading-normal">View Profile</p>
</div>
</div>
<nav class="flex flex-col gap-2">
<a class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-500 dark:text-slate-300 hover:bg-black/5 dark:hover:bg-white/5 transition-colors" href="#">
<span class="material-symbols-outlined">home</span>
<p class="text-slate-800 dark:text-white text-sm font-medium leading-normal">Home</p>
</a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/20 text-primary" href="#">
<span class="material-symbols-outlined">search</span>
<p class="text-sm font-medium leading-normal">Search</p>
</a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-500 dark:text-slate-300 hover:bg-black/5 dark:hover:bg-white/5 transition-colors" href="#">
<span class="material-symbols-outlined">library_music</span>
<p class="text-slate-800 dark:text-white text-sm font-medium leading-normal">Your Library</p>
</a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-500 dark:text-slate-300 hover:bg-black/5 dark:hover:bg-white/5 transition-colors" href="#">
<span class="material-symbols-outlined">add</span>
<p class="text-slate-800 dark:text-white text-sm font-medium leading-normal">Create Playlist</p>
</a>
</nav>
</div>
<button class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-white text-sm font-bold leading-normal tracking-[0.015em] mt-auto">
<span class="truncate">Upgrade to Premium</span>
</button>
</aside>
<!-- Main Content -->
<main class="flex-1 p-6 md:p-8 lg:p-10">
<div class="flex flex-col max-w-7xl mx-auto gap-6">
<!-- SearchBar -->
<div class="px-4 py-3">
<label class="flex flex-col min-w-40 h-12 w-full">
<div class="flex w-full flex-1 items-stretch rounded-xl h-full">
<div class="text-slate-400 dark:text-[#ab9db9] flex border-none bg-slate-200 dark:bg-[#302839] items-center justify-center pl-4 rounded-l-xl border-r-0">
<span class="material-symbols-outlined">search</span>
</div>
<input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-r-xl text-slate-800 dark:text-white focus:outline-0 focus:ring-2 focus:ring-primary/50 border-none bg-slate-200 dark:bg-[#302839] h-full placeholder:text-slate-500 dark:placeholder:text-[#ab9db9] px-4 pl-2 text-base font-normal leading-normal" placeholder="Search for songs, artists, or albums" value="Daft Punk"/>
</div>
</label>
</div>
<!-- Chips -->
<div class="flex gap-3 p-3 overflow-x-auto">
<button class="flex h-8 shrink-0 items-center justify-center gap-x-2 rounded-full bg-primary px-4">
<p class="text-white text-sm font-medium leading-normal">All</p>
</button>
<button class="flex h-8 shrink-0 items-center justify-center gap-x-2 rounded-full bg-slate-200 dark:bg-[#302839] px-4 hover:bg-slate-300 dark:hover:bg-[#4a4058] transition-colors">
<p class="text-slate-800 dark:text-white text-sm font-medium leading-normal">Tracks</p>
</button>
<button class="flex h-8 shrink-0 items-center justify-center gap-x-2 rounded-full bg-slate-200 dark:bg-[#302839] px-4 hover:bg-slate-300 dark:hover:bg-[#4a4058] transition-colors">
<p class="text-slate-800 dark:text-white text-sm font-medium leading-normal">Artists</p>
</button>
<button class="flex h-8 shrink-0 items-center justify-center gap-x-2 rounded-full bg-slate-200 dark:bg-[#302839] px-4 hover:bg-slate-300 dark:hover:bg-[#4a4058] transition-colors">
<p class="text-slate-800 dark:text-white text-sm font-medium leading-normal">Albums</p>
</button>
<button class="flex h-8 shrink-0 items-center justify-center gap-x-2 rounded-full bg-slate-200 dark:bg-[#302839] px-4 hover:bg-slate-300 dark:hover:bg-[#4a4058] transition-colors">
<p class="text-slate-800 dark:text-white text-sm font-medium leading-normal">Playlists</p>
</button>
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
<!-- Left Column: Top Result & Tracks -->
<div class="lg:col-span-2 flex flex-col gap-6">
<!-- SectionHeader and Card -->
<section>
<h2 class="text-slate-800 dark:text-white text-[22px] font-bold leading-tight tracking-[-0.015em] px-4 pb-3 pt-5">Top result</h2>
<div class="p-4">
<div class="flex flex-col sm:flex-row items-stretch justify-between gap-4 rounded-xl bg-slate-200/50 dark:bg-[#211c27] p-4 shadow-sm hover:bg-slate-200 dark:hover:bg-[#2a2333] transition-colors">
<div class="flex flex-[2_2_0px] flex-col gap-4">
<div class="flex flex-col gap-1">
<p class="text-slate-800 dark:text-white text-base font-bold leading-tight">Daft Punk</p>
<p class="text-slate-500 dark:text-[#ab9db9] text-sm font-normal leading-normal">Artist</p>
</div>
<button class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-full h-8 px-4 bg-primary/90 hover:bg-primary text-white gap-2 text-sm font-medium leading-normal w-fit transition-colors">
<span class="material-symbols-outlined text-lg">play_arrow</span>
<span class="truncate">Play</span>
</button>
</div>
<div class="w-full sm:w-auto bg-center bg-no-repeat aspect-square sm:aspect-auto bg-cover rounded-lg flex-1 min-w-[120px] min-h-[120px]" data-alt="Daft Punk helmets glowing with neon lights" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuA2myovwuC1o2WE6aJ99vrA43RIwzkFTRMpcezrzhjHZWn34NX0OoIk3zpsmBwIbS-5hcGK2J3ABZeEfRwcGbPwQNpBgwZNUdo3jlSmj7KVhgexWmsH9CoyNGPZo2Y5l80BQdl_NACLLdQZ8NbCNfZ6tYj-gUwmJ37tS9p5jvPPRn2aHOR_wQVckPwppQkJuYyj_GazomPKJnz97euubToar21sUw49sYxAZP3c3v3VyhVAdngffJz9-xBD4_HrqXZhLw2fRugpTL0x");'></div>
</div>
</div>
</section>
<!-- Songs Section -->
<section>
<h2 class="text-slate-800 dark:text-white text-[22px] font-bold leading-tight tracking-[-0.015em] px-4 pb-3 pt-5">Tracks</h2>
<div class="flex flex-col gap-2 p-4">
<!-- Track Item 1 -->
<div class="group flex items-center gap-4 p-2 rounded-lg hover:bg-slate-200/50 dark:hover:bg-white/5 transition-colors">
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-md size-12" data-alt="Album art for Get Lucky" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDOjYlD8LFBNvlrbChe0dlgvWwd8hIW5xKfzGN1wx79Uxk4Rzmuyzw46qZeroEH1m8b36QLzBGo1ICpY0iFC4hAmGBray8nkg2OHEcYusUoy2HM2lSbfl1zZXdLmL3d9D6z109r4LtDLB2TsywoscTthdftrnypW6MZMgg54RKaVxN8KIq5No61bSQRuldsGVfgh4qLiE1qYQ6MsnLXSrc0ag_lbpGGRrov_ifvtB6ZT8-i-tgTiVc2DKop9rlaKiQucqv8BO46RC3L");'></div>
<div class="flex-1">
<p class="text-slate-800 dark:text-white font-medium">Get Lucky</p>
<p class="text-slate-500 dark:text-slate-400 text-sm">Daft Punk</p>
</div>
<p class="text-slate-500 dark:text-slate-400 text-sm hidden sm:block">Random Access Memories</p>
<p class="text-slate-500 dark:text-slate-400 text-sm ml-auto">4:08</p>
<button class="opacity-0 group-hover:opacity-100 text-slate-800 dark:text-white ml-2 transition-opacity">
<span class="material-symbols-outlined">more_vert</span>
</button>
</div>
<!-- Track Item 2 -->
<div class="group flex items-center gap-4 p-2 rounded-lg hover:bg-slate-200/50 dark:hover:bg-white/5 transition-colors">
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-md size-12" data-alt="Album art for One More Time" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDTO5iCXaDMSH5vxMxklvBmiZj3yYulP8DL3PJ4OBPmaDDM_rHHpDZxHf9y2gZPd7YZGwJoWMYlcdNq1UKPqCC-cZZ5XzCDn6GBT-Ub6pv0mKciU3sREmDpoTW3wuU9ZhQ4rDJPjrC4Yxq_iltvXMEWORV9djm7XiRYc-_tX62wJm7f5j7m3KcF-_Ny5fZ_u-y27Fc5s5VCUeLzxtiZh_U4fddxrjZrpELtHo_yT5GeOx1Ccfp-uQMANdXNdfIKjp-F7fO2AK7rADiw");'></div>
<div class="flex-1">
<p class="text-slate-800 dark:text-white font-medium">One More Time</p>
<p class="text-slate-500 dark:text-slate-400 text-sm">Daft Punk</p>
</div>
<p class="text-slate-500 dark:text-slate-400 text-sm hidden sm:block">Discovery</p>
<p class="text-slate-500 dark:text-slate-400 text-sm ml-auto">5:20</p>
<button class="opacity-0 group-hover:opacity-100 text-slate-800 dark:text-white ml-2 transition-opacity">
<span class="material-symbols-outlined">more_vert</span>
</button>
</div>
<!-- Track Item 3 -->
<div class="group flex items-center gap-4 p-2 rounded-lg hover:bg-slate-200/50 dark:hover:bg-white/5 transition-colors">
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-md size-12" data-alt="Album art for Around the World" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDC20jrStcEHBqF98xd0666nUZQ6z0zy8JrXtoihzY2-VrIlDQAvB_TYDKW86kLregC2oYdCtVfABnBAb3pEBbtvPC-NUMYc5r9VntyQiInlq3bxOa_ZH2OBCAJuz9ahOADzl8lTMVestR5I0vxSudlLFEwUslPf-ihUQvaWiIVB7fY8G_VsNbenMdGIpB3v5R9Oxz0G3PhxPlHpObdrXoi4h_j9QfgR320iDWHXCvdoTywq7vd8r7W-umd7XrpVoXZmCPpsPQIy89e");'></div>
<div class="flex-1">
<p class="text-slate-800 dark:text-white font-medium">Around the World</p>
<p class="text-slate-500 dark:text-slate-400 text-sm">Daft Punk</p>
</div>
<p class="text-slate-500 dark:text-slate-400 text-sm hidden sm:block">Homework</p>
<p class="text-slate-500 dark:text-slate-400 text-sm ml-auto">7:09</p>
<button class="opacity-0 group-hover:opacity-100 text-slate-800 dark:text-white ml-2 transition-opacity">
<span class="material-symbols-outlined">more_vert</span>
</button>
</div>
</div>
</section>
</div>
<!-- Right Column: Artists & Albums -->
<div class="lg:col-span-1 flex flex-col gap-6">
<!-- Artists Section -->
<section>
<h2 class="text-slate-800 dark:text-white text-[22px] font-bold leading-tight tracking-[-0.015em] px-4 pb-3 pt-5">Artists</h2>
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-2 gap-4 p-4">
<div class="flex flex-col items-center gap-2 text-center p-2 rounded-lg hover:bg-slate-200/50 dark:hover:bg-white/5 transition-colors">
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-24" data-alt="The Weeknd posing in a red jacket" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuASQR_RQHqENT9x2OWiKSOg5WWtk1sBgTcKb5sU0XfF08t9D6wwr9bEfxf58dRigul8IAdzFgLPVRJS7wU9Cwcu40m-Vqn38gOgJIomgQDNXRzlh2W-WYO2yYur5b1TyMEWaa2ASlWrusx6BRaypSaQR65JczN7gMhL59C-gmzkpxTv_SMPzrRDv-Gvc6EaOeOHf-PsRPrU3LWBAt3RnSF7YH7O1Iv3kmOlcd9Vn1UJDSieJBIp5wKGc8CN9ATgpd0XGp7dA6PS5H_y");'></div>
<p class="text-slate-800 dark:text-white font-medium">The Weeknd</p>
</div>
<div class="flex flex-col items-center gap-2 text-center p-2 rounded-lg hover:bg-slate-200/50 dark:hover:bg-white/5 transition-colors">
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-24" data-alt="Justice duo standing back to back" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuA5ovOXdxt3Z4Oq9MWlSJuEvoGQKLi3hr4TjrJTFWv93NHzs04yioxovGGQpk0cUtzBUcVJUxrBg8WJmHk3_9uz2GehbNQAv9stqysk1_znzpN1I9QyinsJcjDoXZPyrPZMY1YTvijFmlXyGOUz8KmjfAFnRmkUNftI9_euEQx2L7c0PUATRvxcNLH7EP_YXZl2Bdmb6yzi1oEBWINA6mOmxEOSDuk5p5xeEqI36w1mvmVQro9yKy6uQnddtP1PtY2JL7nVzd0RLLJg");'></div>
<p class="text-slate-800 dark:text-white font-medium">Justice</p>
</div>
</div>
</section>
<!-- Albums Section -->
<section>
<h2 class="text-slate-800 dark:text-white text-[22px] font-bold leading-tight tracking-[-0.015em] px-4 pb-3 pt-5">Albums</h2>
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-2 gap-4 p-4">
<div class="flex flex-col gap-2 p-2 rounded-lg hover:bg-slate-200/50 dark:hover:bg-white/5 transition-colors">
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-lg w-full" data-alt="Album cover for Discovery by Daft Punk" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCdYfRtsYyE-OTS4XLuz0y7iY1Amxf8wVGNBxf6l_7nv3tOnxW4jQrx6YMZdWrSfs7hpPXOhiXjj5wLfDPro_cAlCbftOdBXyhJDAduxK0-H1ljjwN1I183OWb7sCqFx4iPqV6XNMHxNR6EdWYFJMVmgc3YRu5V5N8XUQddVdehuRCwYLmvIw2xNNuf3kjTifCx6av1UZ_vJ-eI3X1V6Jhyjvym8cs9P-mazm3quvkVfuhk2_3Icpvs7i_fdDZOhfJjavyXDTkCKD-Y");'></div>
<div>
<p class="text-slate-800 dark:text-white font-medium">Discovery</p>
<p class="text-slate-500 dark:text-slate-400 text-sm">Daft Punk</p>
</div>
</div>
<div class="flex flex-col gap-2 p-2 rounded-lg hover:bg-slate-200/50 dark:hover:bg-white/5 transition-colors">
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-lg w-full" data-alt="Album cover for Random Access Memories by Daft Punk" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCwO8scR2VvNs-FAhqUZQ6aQ4n6pcRbasn6hEUFjO58suBfBBtwI5DzOEbLtQvT9d3MvSGwNcr4kbbA--wBC61Pq1vUuuyH2Y4nq-l48QTb-A0OPKtRgK6_5MixBRkKIFyTJ4TQ94gPEh9ONDoo4uFuK-5B-BdJsVmQ4y1kzmbHIexL_Ckhu5iHmdfM06D1zQOj1j6GOSZ302NG8EMk7hoURjEAY6EvI2CoueojVKQLT8wTPRc5OMeLv_bkf9RiqRSUstcdN-cnXxDy");'></div>
<div>
<p class="text-slate-800 dark:text-white font-medium">Random Access Memories</p>
<p class="text-slate-500 dark:text-slate-400 text-sm">Daft Punk</p>
</div>
</div>
</div>
</section>
</div>
</div>
</div>
</main>
</div>
</div>
</body></html>
@endsection