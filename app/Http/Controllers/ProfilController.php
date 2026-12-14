<?php

namespace App\Http\Controllers;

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
        ]);

        $request->user()->update($data);

        return redirect()->route('profil')->with('status', 'Profil berhasil diperbarui.');
    }
}
