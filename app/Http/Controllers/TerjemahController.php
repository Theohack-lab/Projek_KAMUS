<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Word;
use App\Services\Penerjemah;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TerjemahController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $kataHariIni = Word::hariIni();

        return view('terjemah', [
            'kataHariIni' => $kataHariIni,
            'hariIniHafal' => $kataHariIni && $user->learnedWords()->whereKey($kataHariIni->id)->exists(),
            'riwayat' => Activity::where('user_id', $user->id)
                ->where('jenis', 'terjemah')
                ->whereNotNull('teks_asal')
                ->latest()->latest('id')
                ->take(3)
                ->get(),
        ]);
    }

    public function proses(Request $request, Penerjemah $penerjemah): JsonResponse
    {
        $data = $request->validate([
            'teks' => ['required', 'string', 'max:500'],
            'arah' => ['required', 'in:id-banjar,banjar-id'],
            'dialek' => ['required', 'in:kuala,hulu'],
        ]);

        $hasil = $penerjemah->terjemahkan($data['teks'], $data['arah'], $data['dialek']);

        Activity::create([
            'user_id' => $request->user()->id,
            'jenis' => 'terjemah',
            'judul' => 'Menerjemahkan kalimat',
            'info' => $data['dialek'] === 'hulu' ? 'Dialek Banjar Hulu' : 'Dialek Banjar Kuala',
            'teks_asal' => $data['teks'],
            'teks_hasil' => mb_substr($hasil['hasil'], 0, 1000),
        ]);

        return response()->json($hasil);
    }
}
