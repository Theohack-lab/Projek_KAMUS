<?php

namespace App\Http\Controllers;

use App\Services\Jalur;
use App\Services\Misi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('dashboard', [
            'user' => $user,
            'peta' => Jalur::peta($user),
            'nilaiLulus' => Jalur::nilaiLulus(),
            'misi' => array_slice(Misi::daftar($user), 0, 3),
            'beruntun' => $user->hariBeruntun(),
            'pekan' => $user->pekan(),
        ]);
    }
}