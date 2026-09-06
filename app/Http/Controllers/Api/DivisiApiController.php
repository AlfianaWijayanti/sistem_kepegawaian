<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Divisi;
use Illuminate\Http\Request;

class DivisiApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $data=Divisi::all();

        return response()->json(['success'=>true,'data'=>$data]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //VALIDASI DATA
        $data=$request->validate([
            'kode'=>'required',
            'nama'=>'required',

        ]);
        //PROSES MENAMBAH DATA
        $divisi=Divisi::create($data);

        //MENGEMBALIKAN RESPON DATA YANG DIBUAT
        return response()->json(['success'=>true,'data'=>$divisi],201);


    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $divisi=Divisi::find($id);

        return response()->json(['success'=>true,'data'=>$divisi]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //mengubah data
        $divisi=Divisi::find($id);

        $divisi->update($request->all());
        
        return response()->json(['success'=>true,'data'=>$divisi]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //menghapus
        $divisi=Divisi::find($id);

        $divisi->delete();

        return response()->json(['success'=>true,'data'=>$divisi]);

    }
}
