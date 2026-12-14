<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\Toko;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class TokoController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('toko', [
            'user' => $user,
            'katalog' => Toko::KATALOG,
            'saldo' => $user->koin(),
            'status' => Toko::status($user),
        ]);
    }

    public function beli(Request $request): JsonResponse
    {
        $kunci = $request->validate(['item' => ['required', 'string']])['item'];
        $user = $request->user();

        try {
            $hadiah = Toko::beli($user, $kunci);
        } catch (RuntimeException $e) {
            return response()->json(['pesan' => $e->getMessage()], 422);
        }

        return $this->keadaan($user, ['nama' => Toko::KATALOG[$kunci]['nama'], 'hadiah' => $hadiah]);
    }

    public function ramuan(Request $request): JsonResponse
    {
        $user = $request->user();

        try {
            Toko::pakaiRamuan($user);
        } catch (RuntimeException $e) {
            return response()->json(['pesan' => $e->getMessage()], 422);
        }

        return $this->keadaan($user);
    }

    private function keadaan(User $user, array $tambah = []): JsonResponse
    {
        return response()->json($tambah + ['saldo' => $user->koin(), 'status' => Toko::status($user)]);
    }
}