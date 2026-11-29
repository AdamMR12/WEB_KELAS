<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function admin(Request $request): View
    {
        $user = $request->user()->load('mahasiswa.kelas');

        return view('dashboard.admin', compact('user'));
    }

    public function user(Request $request): View
    {
        $user = $request->user()->load('mahasiswa.kelas', 'mahasiswa.pengurus.jabatan');

        return view('dashboard.user', compact('user'));
    }
}