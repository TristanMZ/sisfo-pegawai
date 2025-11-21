<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use Illuminate\Http\Request;

class DepartemenController extends Controller
{
    public function index()
    {
        $departemen = Departemen::all();
        return view('departemen.index', compact('departemen'));
    }

    public function create()
    {
        return view('departemen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_departemen' => 'required'
        ]);

        Departemen::create($request->all());

        return redirect()->route('departemen.index')
            ->with('success', 'Departemen berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = Departemen::findOrFail($id);
        return view('departemen.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_departemen' => 'required'
        ]);

        $departemen = Departemen::findOrFail($id);
        $departemen->update($request->all());

        return redirect()->route('departemen.index')
            ->with('success', 'Departemen berhasil diupdate');
    }

    public function destroy($id)
    {
        $departemen = Departemen::findOrFail($id);
        $departemen->delete();

        return redirect()->route('departemen.index')
            ->with('success', 'Departemen berhasil dihapus');
    }
}