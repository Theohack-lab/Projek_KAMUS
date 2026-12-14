<?php

namespace App\Http\Controllers;

use App\Models\Word;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KamusController extends Controller
{
    /** Jumlah kartu kata per halaman. */
    public const PER_HALAMAN = 6;

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $kategori = (string) $request->query('kategori');
        $arah = $request->query('arah') === 'indonesia' ? 'indonesia' : 'banjar';

        $kata = Word::query()
            ->when($q !== '', fn ($s) => $s->where(function ($w) use ($q) {
                $w->where('indonesia', 'like', "%{$q}%")
                    ->orWhere('banjar_kuala', 'like', "%{$q}%")
                    ->orWhere('banjar_hulu', 'like', "%{$q}%");
            }))
            ->when($kategori !== '', fn ($s) => $s->where('kategori', $kategori))
            ->orderBy($arah === 'banjar' ? 'banjar_kuala' : 'indonesia')
            ->paginate(self::PER_HALAMAN)
            ->withQueryString();

        $daftarKategori = Word::select('kategori', DB::raw('count(*) as total'))
            ->groupBy('kategori')
            ->orderBy('kategori')
            ->get();

        $hafal = DB::table('learned_words')
            ->where('user_id', $request->user()->id)
            ->pluck('word_id')
            ->flip();

        return view('kamus', [
            'kata' => $kata,
            'q' => $q,
            'kategori' => $kategori,
            'arah' => $arah,
            'daftarKategori' => $daftarKategori,
            'totalKata' => $daftarKategori->sum('total'),
            'hafal' => $hafal,
        ]);
    }
}
