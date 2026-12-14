<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\LevelProgress;
use App\Models\QuizResult;
use App\Services\Jalur;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Services\Toko;

class LevelController extends Controller
{
    public function tampil(Request $request, string $bagian, int $level)
    {
        $data = $this->cari($bagian, $level);

        if (Jalur::statusLevel($request->user(), $bagian, $level) === 'kunci') {
            return redirect()->route('dashboard');
        }

        // Belajar memakai kopi: habis -> arahkan ke toko
        if (Toko::status($request->user())['kopi'] < 1) {
            return redirect()->route('toko')->with('galat', 'Kopimu habis! Tunggu isi ulang otomatis (1 kopi tiap 10 menit) atau beli kopi di toko.');
        }

        return view('level', [
            'bagian' => $data,
            'slug' => $bagian,
            'level' => $level,
            'jumlahLevel' => Jalur::jumlahLevel(),
            'nilaiLulus' => Jalur::nilaiLulus(),
            'materi' => Jalur::materi($bagian, $level),
            'soal' => Jalur::soal($bagian, $level),
            'langsung' => $request->boolean('mulai'),
        ]);
    }

    public function selesai(Request $request, string $bagian, int $level): JsonResponse
    {
        $data = $this->cari($bagian, $level);
        $user = $request->user();

        abort_if(Jalur::statusLevel($user, $bagian, $level) === 'kunci', 403);

        $total = Jalur::jumlahSoal();
        $skor = $request->validate(['skor' => ['required', 'integer', 'min:0', "max:$total"]])['skor'];
        $lulus = $skor >= Jalur::nilaiLulus();
        abort_unless(Toko::pakaiKopi($user), 422, 'Kopimu habis.');
        
        $progres = LevelProgress::firstOrNew(['user_id' => $user->id, 'bagian' => $bagian, 'level' => $level]);
        $progres->skor_terbaik = max((int) $progres->skor_terbaik, $skor);
        $progres->selesai = $progres->selesai || $lulus;
        $progres->save();

        QuizResult::create(['user_id' => $user->id, 'skor' => $skor, 'total' => $total]);
        Activity::create([
            'user_id' => $user->id,
            'jenis' => 'kuis',
            'judul' => "Level $level · {$data['judul']}",
            'info' => 'Skor '.(int) round($skor / $total * 100).'%',
        ]);

        $lanjut = $lulus ? Jalur::berikutnya($bagian, $level) : null;

        return response()->json([
            'lulus' => $lulus,
            'berikutnya' => $lanjut ? route('level', ['bagian' => $lanjut[0], 'level' => $lanjut[1]]).'?mulai=1' : null,
        ]);
    }

    private function cari(string $bagian, int $level): array
    {
        $data = Jalur::bagian($bagian);

        abort_unless($data && $level >= 1 && $level <= Jalur::jumlahLevel(), 404);

        return $data;
    }
}