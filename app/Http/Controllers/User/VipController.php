<?php

namespace App\Http\Controllers\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VipController extends Controller
{
    public function index()
    {
        return view('user.vip');
    }
    public function payment()
{
    if (auth()->user()->is_vip) {
        return redirect()->route('vip')->with('message', 'Bạn đã là VIP rồi 🎉');
    }

    return view('user.payment');
}
}
