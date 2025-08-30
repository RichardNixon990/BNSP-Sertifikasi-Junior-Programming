<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Kontak;
use Illuminate\Http\Request;

class KontakController extends Controller
{

    public function view(){
        return view('kontak');
    }

public function index()
    {
        try {
            $kontaks = Kontak::paginate(10);
            return view('kontak.index', compact('kontaks'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:kontaks,email',
                'deskripsi' => 'required',
            ]);

            Kontak::create([
                'name' => $request->name,
                'email' => $request->email,
                'deskripsi' => $request->deskripsi,
            ]);

            return redirect()->back()->with('success', 'Kontak berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function update(Request $request, Kontak $kontak)
    {
        try {
            $request->validate([
                'name' => 'nullable|string|max:255',
                'email' => 'nullable|email|unique:kontaks,email,' . $kontak->id,
                'deskripsi' => 'nullable',
            ]);

            $kontak->update([
                'name' => $request->name ?? $kontak->name,
                'email' => $request->email ?? $kontak->email,
                'deskripsi' => $request->deskripsi ?? $kontak->deskripsi,
            ]);

            return redirect()->back()->with('success', 'Kontak berhasil diupdate!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function delete(Kontak $kontak)
    {
        try {
            $kontak->delete();
            return redirect()->back()->with('success', 'Kontak berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
