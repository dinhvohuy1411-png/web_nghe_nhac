@extends('layouts.app')

@section('title', 'Trang chủ')

@section('content')
    <!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>My Library - Music App</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Spline+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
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
<body class="bg-background-light dark:bg-background-dark font-display text-[#333333] dark:text-white">
<div class="relative flex h-screen w-full flex-col overflow-hidden">
<div class="flex h-full flex-1">
<!-- SideNavBar -->
<aside class="flex w-64 flex-col justify-between border-r border-gray-200/10 dark:border-white/10 p-4 bg-background-light dark:bg-background-dark">
<div class="flex flex-col gap-4">
<div class="flex items-center gap-3">
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" data-alt="User avatar image" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCLv_sIUe8rpBTxdbbhOYkPso5xg5Te7CwH4cYhhQxUsHUBkVpV016KGcKRAAhRXR_BZ2QBl0fMtpDjvKpz78k7DSUxNNR-uxJmOYlbhzKzgu_Hn5MQkgQr-L9GF_YllLk4AtVkUvcmLTwufw5cqtTk0vmo_EsVpk1tbEckey2eQ5RR86X9WxZKG0CYtR3iNXCi84ofHACE56_RgF67BCPgq4Nm5ue9C8wrfw-RzDvVNz8Y0nbIbotlyz3DtiIvog0CkmRdlQ4mSRMt");'></div>
<div class="flex flex-col">
<h1 class="text-base font-medium leading-normal dark:text-white">David Miller</h1>
<p class="text-sm font-normal leading-normal text-gray-500 dark:text-gray-400">david.miller@email.com</p>
</div>
</div>
<nav class="flex flex-col gap-2 mt-4">
<a class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/20 text-primary dark:text-white dark:bg-primary" href="#">
<span class="material-symbols-outlined">favorite</span>
<p class="text-sm font-medium leading-normal">Liked Songs</p>
</a>
<a class="flex items-center gap-3 px-3 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-white/10 rounded-lg" href="#">
<span class="material-symbols-outlined">playlist_play</span>
<p class="text-sm font-medium leading-normal">Playlists</p>
</a>
<a class="flex items-center gap-3 px-3 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-white/10 rounded-lg" href="#">
<span class="material-symbols-outlined">mic_external_on</span>
<p class="text-sm font-medium leading-normal">Artists</p>
</a>
</nav>
</div>
<button class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-white text-sm font-bold leading-normal tracking-[0.015em]">
<span class="truncate">New Playlist</span>
</button>
</aside>
<!-- Main Content -->
<main class="flex flex-1 flex-col overflow-y-auto">
<!-- TopNavBar -->
<header class="flex sticky top-0 items-center justify-between whitespace-nowrap border-b border-gray-200/10 dark:border-white/10 px-10 py-3 bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-sm z-10">
<div class="flex items-center gap-4">
<div class="size-6 text-primary">
<svg fill="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 2C6.486 2 2 6.486 2 12s4.486 10 10 10 10-4.486 10-10S17.514 2 12 2Zm0 18c-4.411 0-8-3.589-8-8s3.589-8 8-8 8 3.589 8 8-3.589 8-8 8Z"></path><path d="M12 6c-3.309 0-6 2.691-6 6s2.691 6 6 6 6-2.691 6-6-2.691-6-6-6Zm0 10c-2.206 0-4-1.794-4-4s1.794-4 4-4 4 1.794 4 4-1.794 4-4 4Z"></path><path d="M12 9c-1.654 0-3 1.346-3 3s1.346 3 3 3 3-1.346 3-3-1.346-3-3-3Z"></path></svg>
</div>
<h2 class="text-lg font-bold leading-tight tracking-[-0.015em] dark:text-white">My Library</h2>
</div>
<div class="flex flex-1 justify-end gap-4 items-center">
<label class="flex flex-col min-w-40 !h-10 max-w-64">
<div class="flex w-full flex-1 items-stretch rounded-lg h-full">
<div class="text-gray-500 dark:text-gray-400 flex border-none bg-gray-100 dark:bg-white/10 items-center justify-center pl-4 rounded-l-lg border-r-0">
<span class="material-symbols-outlined">search</span>
</div>
<input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-gray-800 dark:text-white focus:outline-0 focus:ring-0 border-none bg-gray-100 dark:bg-white/10 focus:border-none h-full placeholder:text-gray-500 dark:placeholder:text-gray-400 px-4 rounded-l-none border-l-0 pl-2 text-base font-normal leading-normal" placeholder="Search" value=""/>
</div>
</label>
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" data-alt="User profile avatar" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDrB_trHL4RtgT_EMiR16j1x7sMMBUuRL1qaOsi-4xoXl_g2M_G5KkW2fzzoX5VecdU9ZkbcCahoXiukxBsGcgbPnlrKVrMBQfyBOUahH04RFJkKYqTchnvkitqhqh3huNSszUjLa33gJhnz8MrlKtmae0x4mD0ONbNFvQw-p8wN9M2ZpwmN9vgjVVew_a7LAO4xpQJsr2tjUqg7j6ZJyZfZ3TExUmg6PJC6Gwr8HunpfANIkXkJV63XaEWCUHxXIJxUsljRNwKITOv");'></div>
</div>
</header>
<div class="flex-1 px-10 py-8">
<!-- PageHeading -->
<div class="flex flex-wrap justify-between items-center gap-4 mb-6">
<div class="flex min-w-72 flex-col gap-1">
<p class="text-4xl font-black leading-tight tracking-[-0.033em] dark:text-white">Liked Songs</p>
<p class="text-base font-normal leading-normal text-gray-500 dark:text-gray-400">542 songs</p>
</div>
<button class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-gray-100 dark:bg-white/10 text-gray-800 dark:text-white text-sm font-bold leading-normal tracking-[0.015em] gap-2">
<span class="material-symbols-outlined text-base">add</span>
<span class="truncate">Add Music</span>
</button>
</div>
<!-- Table -->
<div class="py-3 @container">
<div class="flex overflow-hidden rounded-xl border border-gray-200/10 dark:border-white/10 bg-background-light dark:bg-background-dark">
<table class="w-full">
<thead>
<tr class="bg-gray-50 dark:bg-white/5">
<th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400 w-1/2 sm:w-2/5">Title</th>
<th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400 w-1/4 sm:w-1/5">Artist</th>
<th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400 hidden sm:table-cell sm:w-1/5">Album</th>
<th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400 w-1/4 sm:w-1/5">Duration</th>
</tr>
</thead>
<tbody>
<tr class="border-t border-gray-200/10 dark:border-white/10 hover:bg-gray-50 dark:hover:bg-white/5 cursor-pointer">
<td class="h-[72px] px-6 py-2 text-sm font-medium dark:text-white">Blinding Lights</td>
<td class="h-[72px] px-6 py-2 text-sm text-gray-600 dark:text-gray-300">The Weeknd</td>
<td class="h-[72px] px-6 py-2 text-sm text-gray-600 dark:text-gray-300 hidden sm:table-cell">After Hours</td>
<td class="h-[72px] px-6 py-2 text-sm text-gray-600 dark:text-gray-300">3:20</td>
</tr>
<tr class="border-t border-gray-200/10 dark:border-white/10 hover:bg-gray-50 dark:hover:bg-white/5 cursor-pointer">
<td class="h-[72px] px-6 py-2 text-sm font-medium dark:text-white">As It Was</td>
<td class="h-[72px] px-6 py-2 text-sm text-gray-600 dark:text-gray-300">Harry Styles</td>
<td class="h-[72px] px-6 py-2 text-sm text-gray-600 dark:text-gray-300 hidden sm:table-cell">Harry's House</td>
<td class="h-[72px] px-6 py-2 text-sm text-gray-600 dark:text-gray-300">2:47</td>
</tr>
<tr class="border-t border-gray-200/10 dark:border-white/10 hover:bg-gray-50 dark:hover:bg-white/5 cursor-pointer">
<td class="h-[72px] px-6 py-2 text-sm font-medium dark:text-white">Levitating</td>
<td class="h-[72px] px-6 py-2 text-sm text-gray-600 dark:text-gray-300">Dua Lipa</td>
<td class="h-[72px] px-6 py-2 text-sm text-gray-600 dark:text-gray-300 hidden sm:table-cell">Future Nostalgia</td>
<td class="h-[72px] px-6 py-2 text-sm text-gray-600 dark:text-gray-300">3:23</td>
</tr>
<tr class="border-t border-gray-200/10 dark:border-white/10 hover:bg-gray-50 dark:hover:bg-white/5 cursor-pointer">
<td class="h-[72px] px-6 py-2 text-sm font-medium dark:text-white">Good 4 U</td>
<td class="h-[72px] px-6 py-2 text-sm text-gray-600 dark:text-gray-300">Olivia Rodrigo</td>
<td class="h-[72px] px-6 py-2 text-sm text-gray-600 dark:text-gray-300 hidden sm:table-cell">SOUR</td>
<td class="h-[72px] px-6 py-2 text-sm text-gray-600 dark:text-gray-300">2:58</td>
</tr>
<tr class="border-t border-gray-200/10 dark:border-white/10 hover:bg-gray-50 dark:hover:bg-white/5 cursor-pointer">
<td class="h-[72px] px-6 py-2 text-sm font-medium dark:text-white">Watermelon Sugar</td>
<td class="h-[72px] px-6 py-2 text-sm text-gray-600 dark:text-gray-300">Harry Styles</td>
<td class="h-[72px] px-6 py-2 text-sm text-gray-600 dark:text-gray-300 hidden sm:table-cell">Fine Line</td>
<td class="h-[72px] px-6 py-2 text-sm text-gray-600 dark:text-gray-300">2:54</td>
</tr>
</tbody>
</table>
</div>
</div>
</div>
</main>
</div>
<!-- MediaPlayer -->
<footer class="sticky bottom-0 z-20 border-t border-gray-200/10 dark:border-white/10 px-4 py-3 bg-background-light dark:bg-background-dark">
<div class="flex items-center justify-between">
<div class="flex items-center gap-4 overflow-hidden w-1/3">
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-lg size-14 shrink-0" data-alt="Album art for Blinding Lights" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCDniZFSfT2x3V-JNRvVZErTmKH0bmPAdzCggkzXNfrK0jXtgh4ePP5q0FZzZTuAFdDQtBpJN8KFbHbB2UiLDl9XzArYpgxshjq5Z6pei-s4O_kgqSxJlqkT_qcq6bYk5xaBDS0UMRvZh9MRKtgCQXtuX6XWHVOEuO_WHIKex2X5oH59KPm8mnGqD7gPfyl_Gev0kYG80oHHDkTEfb4FMs7_rLNgdIMFdvepFpOResYvPl3BNzZDBWNjVk2Zm1HkdqrJ_WVbGl_AZI5");'></div>
<div class="flex-1">
<p class="text-base font-bold leading-tight truncate dark:text-white">Blinding Lights</p>
<p class="text-sm font-normal leading-normal truncate text-gray-500 dark:text-gray-400">The Weeknd</p>
</div>
</div>
<div class="flex flex-col gap-1.5 items-center w-1/3">
<div class="flex items-center gap-4 text-gray-800 dark:text-white">
<button class="flex shrink-0 items-center justify-center size-8 text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">
<span class="material-symbols-outlined text-2xl">skip_previous</span>
</button>
<button class="flex shrink-0 items-center justify-center rounded-full size-10 bg-primary text-white">
<span class="material-symbols-outlined text-2xl fill">play_arrow</span>
</button>
<button class="flex shrink-0 items-center justify-center size-8 text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">
<span class="material-symbols-outlined text-2xl">skip_next</span>
</button>
</div>
<div class="flex w-full max-w-md items-center gap-2">
<p class="text-xs font-medium leading-normal tracking-[0.015em] text-gray-500 dark:text-gray-400">1:17</p>
<div class="group flex h-4 w-full items-center justify-center cursor-pointer">
<div class="h-1 w-full rounded-full bg-gray-200 dark:bg-white/20 relative">
<div class="h-1 rounded-full bg-primary" style="width: 45%;"></div>
<div class="absolute size-3 rounded-full bg-primary top-1/2 -translate-y-1/2 -translate-x-1/2 opacity-0 group-hover:opacity-100" style="left: 45%;"></div>
</div>
</div>
<p class="text-xs font-medium leading-normal tracking-[0.015em] text-gray-500 dark:text-gray-400">3:20</p>
</div>
</div>
<div class="flex items-center justify-end gap-3 w-1/3">
<span class="material-symbols-outlined text-gray-600 dark:text-gray-300">volume_up</span>
<div class="group flex h-4 w-24 items-center justify-center cursor-pointer">
<div class="h-1 w-full rounded-full bg-gray-200 dark:bg-white/20 relative">
<div class="h-1 rounded-full bg-primary" style="width: 70%;"></div>
<div class="absolute size-3 rounded-full bg-primary top-1/2 -translate-y-1/2 -translate-x-1/2 opacity-0 group-hover:opacity-100" style="left: 70%;"></div>
</div>
</div>
</div>
</div>
</footer>
</div>
</body></html>
    <!-- Thay thế ảnh bằng {{ asset() }} hoặc Vite -->
@endsection