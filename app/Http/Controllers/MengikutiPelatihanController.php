<?php

namespace App\Http\Controllers;

use App\Models\MengikutiPelatihan;
use App\Models\Pegawai;
use App\Models\Pelatihan;
use Illuminate\Http\Request;

class MengikutiPelatihanController extends Controller
{
    //
    public function index(){
        $mp=MengikutiPelatihan::with(['pegawai','pelatihan'])->get();
        return view ('mengikuti-pelatihan.index',compact('mp'));
    }
    public function create(){
        $pegawai=Pegawai::all();
        $pelatihan=Pelatihan::all();
        return view('mengikuti-pelatihan.create',compact('pegawai','pelatihan'));
    }
    public function store(Request $r){
        $r->validate([
            'pegawai_id'=>'required|exists:pegawais,id',
            'pelatihan_id'=>'required|exists:pelatihans,id'
        ]);

        MengikutiPelatihan::create($r->all());

        return redirect()->route('mengikuti-pelatihan.index');
        
    }
    public function edit(MengikutiPelatihan $mengikuti_pelatihan){
        $pegawai=Pegawai::all();
        $pelatihan=Pelatihan::all();

        return view('mengikuti-pelatihan.edit',compact('pegawai','pelatihan','mengikuti_pelatihan'));
    }
    public function update(Request $r, MengikutiPelatihan $mengikuti_pelatihan){
        $r->validate([
            'pegawai_id'=>'required|exists:pegawais,id',
            'pelatihan_id'=>'required|exists:pelatihans,id'
        ]);

        $mengikuti_pelatihan->update($r->all());

        return redirect()->route('mengikuti-pelatihan.index');
    }
    public function destroy(MengikutiPelatihan $mengikuti_pelatihan){
        $mengikuti_pelatihan->delete();
        return redirect()->route('mengikuti-pelatihan.index');
    }

}

