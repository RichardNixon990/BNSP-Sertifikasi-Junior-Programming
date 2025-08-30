<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KegiatanController extends Controller
{

    public function view(){
        return view('Kegiatan');
    }
    public function index(Request $request)
    {
        try {
            $kegiatan = Kegiatan::paginate(10);
            // return view('kegiatan.index', compact('kegiatan'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'judul' => 'required|string|max:255',
                'foto' => 'required|mimes:jpg,jpeg,png,webp|max:2048',
                'deskripsi' => 'required'
            ]);

            $fotoPath = $request->file('foto')->store('kegiatan', 'public');

            Kegiatan::create([
                'judul' => $request->judul,
                'foto' => $fotoPath,
                'deskripsi' => $request->deskripsi,
            ]);

            return redirect()->back()->with('success', 'Kegiatan berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function update(Request $request, Kegiatan $kegiatan)
    {
        try {
            $request->validate([
                'judul' => 'nullable|string|max:255',
                'foto' => 'nullable|mimes:jpg,jpeg,png,webp|max:2048',
                'deskripsi' => 'nullable'
            ]);

            if ($request->file('foto')) {
                Storage::delete('public/' . $kegiatan->foto);
                $kegiatan->foto = $request->file('foto')->store('kegiatan', 'public');
            }

            $kegiatan->judul = $request->judul ?? $kegiatan->judul;
            $kegiatan->deskripsi = $request->deskripsi ?? $kegiatan->deskripsi;
            $kegiatan->save();

            return redirect()->back()->with('success', 'Kegiatan berhasil diupdate!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function delete(Kegiatan $kegiatan)
    {
        try {
            if ($kegiatan->foto && Storage::disk('public')->exists($kegiatan->foto)) {
                Storage::disk('public')->delete($kegiatan->foto);
            }
            $kegiatan->delete();

            return redirect()->back()->with('success', 'Kegiatan berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}

