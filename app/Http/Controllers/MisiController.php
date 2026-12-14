<?php

namespace App\Http\Controllers;

use App\Services\Misi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MisiController extends Controller
{
    public function index(Request $request)
    {
        $misi = Misi::daftar($request->user());

        return view('misi', [
            'user' => $request->user(),
            'misi' => $misi,
            'diambil' => count(array_filter($misi, fn ($m) => $m['status'] === 'diklaim')),
        ]);
    }

    public function klaim(Request $request, string $kode): JsonResponse
    {
        abort_unless(array_key_exists($kode, Misi::DAFTAR), 404);

        $user = $request->user();
        $koin = Misi::klaim($user, $kode);

        abort_if($koin === null, 422, 'Misi belum selesai atau hadiah sudah diambil.');

        return response()->json(['koin' => $koin, 'saldo' => $user->koin()]);
    }
}