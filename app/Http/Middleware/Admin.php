<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class Admin
{
    public function handle($request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->withErrors([
                'msg' => 'Bạn cần đăng nhập'
            ]);
        }

        if (!Auth::user()->is_admin) {
            return redirect('/')->withErrors([
                'msg' => 'Bạn không có quyền truy cập trang admin'
            ]);
        }

        return $next($request);
    }
}
