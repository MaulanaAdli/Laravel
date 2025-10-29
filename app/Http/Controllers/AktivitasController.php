<?php

namespace App\Http\Controllers;

use App\Models\Aktivitas;
use Illuminate\Http\Request;

class AktivitasController extends Controller
{
    function index(){
        $aktivitas = Aktivitas::latest()->get();
        return view('aktivitas.index', compact('aktivitas'));
        
    }

    public function create()
    {
        return view('aktivitas.create');
    }
    public function store(Request $request){

        $request->validate([
            'nama_aktivitas' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal' => 'required|date',
          
        ]);
        Aktivitas :: create($request->all());
        return redirect()->route('aktivitas')->with('secces','Aktivitas berhasil ditambahkan');
        
    }
    public function edit($id){
        $aktivitas = Aktivitas::FindOrFail($id);
        return view('aktivitas.edit', compact('aktivitas'));
    }
    public function update(Request $request, $id)
{
    $request->validate([
        'nama_aktivitas' => 'required|string|max:255',
        'deskripsi' => 'required|string',
        'tanggal' => 'required|date',
        'status' => 'required|boolean', 
    ]);

    $aktivitas = Aktivitas::findOrFail($id);
    $aktivitas->update([
        'nama_aktivitas' => $request->nama_aktivitas,
        'deskripsi' => $request->deskripsi,
        'tanggal' => $request->tanggal,
        'status' => $request->status, 
    ]);

    return redirect()->route('aktivitas')->with('success','Aktivitas berhasil diperbarui');
}
    public function destroy($id){
        $aktivitas = Aktivitas::FindOrFail($id);
        $aktivitas->delete();
        return redirect()->route('aktivitas')->with('secces','Aktivitas berhasil dihapus');
    }
    public function show($id){
        $aktivitas = Aktivitas::FindOrFail($id);
        return view('aktivitas.show', compact('aktivitas'));
    }
}
