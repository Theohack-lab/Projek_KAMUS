<?php

namespace App\Http\Controllers;

use App\Services\Liga;
use Illuminate\Http\Request;

class LigaController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('peringkat', ['user' => $user] + Liga::halaman($user));
    }
}