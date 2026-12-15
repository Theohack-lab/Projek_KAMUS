<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        $ringkas = $user->ringkasan();

        return view('profil.show', [
            'user' => $user,
            'ringkas' => $ringkas,
            'beruntun' => $user->hariBeruntun(),
            'pekan' => $user->pekan(),
            'lencana' => $user->lencana($ringkas),
        ]);
    }

    public function edit(Request $request)
    {
        return view('profil.edit', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user = $request->user();
        $user->fill(collect($data)->except('foto')->all());

        if ($request->hasFile('foto')) {
            $this->hapusFoto($user);

            $berkas = $request->file('foto');
            $nama = $user->id.'-'.time().'.'.$berkas->extension();
            $berkas->move(public_path('foto-profil'), $nama);
            $user->foto = $nama;
        } elseif ($request->boolean('hapus_foto')) {
            $this->hapusFoto($user);
            $user->foto = null;
        }

        $user->save();

        return redirect()->route('profil')->with('status', 'Profil berhasil diperbarui.');
    }

    private function hapusFoto($user): void
    {
        if ($user->foto) {
            File::delete(public_path('foto-profil/'.basename($user->foto)));
        }
    }
}
