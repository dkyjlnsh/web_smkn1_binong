<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::latest()->get();
        return view('admin.banner', compact('banners'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'  => ['nullable', 'string', 'max:150'],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'aktif'  => ['nullable', 'boolean'],
        ]);

        $path = $request->file('gambar')->store('banners', 'public');
        $isAktif = $request->boolean('aktif', true);

        if ($isAktif) {
            Banner::where('aktif', true)->update(['aktif' => false]);
        }

        Banner::create([
            'judul'  => $validated['judul'] ?? 'Banner Utama Sekolah',
            'gambar' => $path,
            'aktif'  => $isAktif,
        ]);

        return redirect()->route('admin.banner')->with('sukses', 'Banner sekolah berhasil ditambahkan.');
    }

    public function update(Request $request, Banner $banner)
    {
        $validated = $request->validate([
            'judul'  => ['nullable', 'string', 'max:150'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'aktif'  => ['nullable', 'boolean'],
        ]);

        $isAktif = $request->boolean('aktif');

        if ($request->hasFile('gambar')) {
            if ($banner->gambar && Storage::disk('public')->exists($banner->gambar)) {
                Storage::disk('public')->delete($banner->gambar);
            }
            $banner->gambar = $request->file('gambar')->store('banners', 'public');
        }

        if ($isAktif) {
            Banner::where('id', '!=', $banner->id)->update(['aktif' => false]);
        }

        $banner->judul = $validated['judul'] ?? $banner->judul;
        $banner->aktif = $isAktif;
        $banner->save();

        return redirect()->route('admin.banner')->with('sukses', 'Banner sekolah berhasil diperbarui.');
    }

    public function destroy(Banner $banner)
    {
        if ($banner->gambar && Storage::disk('public')->exists($banner->gambar)) {
            Storage::disk('public')->delete($banner->gambar);
        }

        $banner->delete();

        return redirect()->route('admin.banner')->with('sukses', 'Banner sekolah berhasil dihapus.');
    }
}