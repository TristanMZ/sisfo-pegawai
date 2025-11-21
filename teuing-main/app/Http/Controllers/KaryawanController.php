<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawan = Karyawan::all();
        return view('karyawan.index', ['karyawan' => $karyawan]);  
    }

    public function create()
{
    $departemen = \App\Models\Departemen::all(); 
    return view('karyawan.create', compact('departemen'));
}

    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|unique:karyawan,nip',
            'nama_karyawan' => 'required',
            'gaji_karyawan' => 'required|numeric',
            'alamat' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'departemen_id' => 'nullable|exists:departemen,id'
        ],[
            'nip.required' => 'NIP Wajib Diisi',
            'nip.unique' => 'NIP Sudah Terdaftar',
            'nama_karyawan.required' => 'Nama Karyawan Wajib Diisi',
            'gaji_karyawan.required' => 'Gaji Karyawan Wajib Diisi',
            'alamat.required' => 'Alamat Karyawan Wajib Diisi',
            'jenis_kelamin.required'=> 'Jenis Kelamin Wajib Diisi',
        ]);

        Karyawan::create($request->all());

        return redirect()->route('karyawan.index')
               ->with('success', 'Karyawan Berhasil Ditambahkan');
    }

    public function show(Karyawan $karyawan)
    {
        //
    }

    public function edit($id)
{
    $data = Karyawan::findOrFail($id);
    $departemen = \App\Models\Departemen::all();
    return view('karyawan.edit', compact('data', 'departemen'));
}
    public function update(Request $request, $id)
    {
        $request->validate([
            'nip' => 'required|unique:karyawan,nip,' . $id,
            'nama_karyawan' => 'required',
            'gaji_karyawan' => 'required|numeric',
            'alamat' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'departemen_id' => 'nullable|exists:departemen,id'
        ],[
            'nip.required' => 'NIP Wajib Diisi',
            'nip.unique' => 'NIP Sudah Terdaftar',
            'nama_karyawan.required' => 'Nama Karyawan Wajib Diisi',
            'gaji_karyawan.required' => 'Gaji Karyawan Wajib Diisi',
            'alamat.required' => 'Alamat Karyawan Wajib Diisi',
            'jenis_kelamin.required'=> 'Jenis Kelamin Wajib Diisi',
             'departemen_id' => $request->departemen_id, // ← pastikan baris ini adalah benarA
        ]);

        $karyawan = Karyawan::findOrFail($id);
        $karyawan->update($request->all());

        return redirect()->route('karyawan.index')
               ->with('success', 'Karyawan Berhasil Diupdate');
    }

    public function destroy($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $karyawan->delete();

        return redirect()->route('karyawan.index')
               ->with('success', 'Karyawan Berhasil Dihapus');
    }
}