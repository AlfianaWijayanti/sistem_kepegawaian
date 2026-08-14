<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use Illuminate\Http\Request;

class DivisiController extends Controller
{
    public function index()
    {
        // Mengambil semua data divisi dari database
        $divisi = Divisi::all(); 
        
        // Membuka halaman utama dan mengirimkan datanya
        return view('divisi.index', compact('divisi'));
    }
        public function create()
    {
        return view('divisi.create');
    }

    public function store(Request $r)
    {
        $r->validate([
            'kode' => 'required|unique:divisis',
            'nama' => 'required'
        ]);

        // Menyimpan data ke database
        Divisi::create($r->all());

        return redirect()
            ->route('divisi.index')
            ->with('success', 'Tersimpan');
    }
    public function edit(Divisi $divisi)
    {
        return view('divisi.edit', compact('divisi'));
    }

    public function update(Request $r, Divisi $divisi)
    {
        $r->validate([
            'kode' => 'required|unique:divisis,kode,' . $divisi->id,
            'nama' => 'required'
        ]);

        $divisi->update($r->all());

        return redirect()
            ->route('divisi.index')
            ->with('success', 'Data berhasil diubah');
    }
    public function destroy(Divisi $divisi)
    {
        $divisi->delete();

        return redirect()
            ->route('divisi.index')
            ->with('success', 'Terhapus');
    }

}
