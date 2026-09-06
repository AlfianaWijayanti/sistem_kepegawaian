<?php

namespace App\Http\Controllers;

use App\Models\Pelatihan;
use Illuminate\Http\Request;

class PelatihanController extends Controller
{
    //
    public function index(){
        $pelatihan = Pelatihan::all();
        return view('pelatihan.index',compact('pelatihan'));


    }
    public function create(){
        return view('pelatihan.create');

    }
    public function store(Request $r){
        $r->validate([
            'nama_pelatihan'=>'required|max:20',
            'deskripsi'=>'nullable'
        ]);

        Pelatihan::create($r->all());
        return redirect()->route('pelatihan.index');
    }
    public function edit (Pelatihan $pelatihan){
        return view ('pelatihan.edit',compact('pelatihan'));

    }

    public function update (Request $r, Pelatihan $pelatihan){
        $r->validate([
            'nama_pelatihan'=>'required|max:20',
            'deskripsi'=>'nullable'
        ]);
        $pelatihan->update($r->all());
        return redirect()->route('pelatihan.index');
    }
    public function delete(Pelatihan $pelatihan){
        $pelatihan->delete();
        return redirect()->route('pelatihan.index');
    }

}
