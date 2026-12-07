<?php

namespace App\Http\Controllers;

use App\Models\Keunggulan;
use Illuminate\Http\Request;

class KeunggulanController extends Controller
{
    public function index()
    {
        $keunggulans = Keunggulan::orderBy('urutan', 'asc')->orderBy('id', 'asc')->get();
        return view('admin.keunggulan', compact('keunggulans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul'     => 'required|string|max:150',
            'deskripsi' => 'required|string|max:500',
            'urutan'    => 'nullable|integer|min:1',
        ]);

        $data['urutan'] = $data['urutan'] ?? (Keunggulan::max('urutan') + 1);

        Keunggulan::create($data);

        return back()->with('sukses', 'Poin keunggulan berhasil ditambahkan.');
    }

    public function update(Request $request, Keunggulan $keunggulan)
    {
        $data = $request->validate([
            'judul'     => 'required|string|max:150',
            'deskripsi' => 'required|string|max:500',
            'urutan'    => 'required|integer|min:1',
        ]);

        $keunggulan->update($data);

        return back()->with('sukses', 'Poin keunggulan berhasil diperbarui.');
    }

    public function destroy(Keunggulan $keunggulan)
    {
        $keunggulan->delete();
        return back()->with('sukses', 'Poin keunggulan berhasil dihapus.');
    }
}