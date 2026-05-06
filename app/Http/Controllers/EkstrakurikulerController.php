<?php

namespace App\Http\Controllers;

use App\Models\Ekstrakurikuler;
use Illuminate\Http\Request;

class EkstrakurikulerController extends Controller
{
    public function index()
    {
        $data = Ekstrakurikuler::all();
        return view('ekstra.index', compact('data'));
    }

    public function create()
    {
        return view('ekstra.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_siswa' => 'required',
            'kelas' => 'required',
            'ekstrakurikuler' => 'required',
            'hari_latihan' => 'required',
            'status' => 'required'
        ]);

        Ekstrakurikuler::create($request->all());

        return redirect('/ekstra')->with('success','Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = Ekstrakurikuler::findOrFail($id);
        return view('ekstra.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Ekstrakurikuler::findOrFail($id);
        $data->update($request->all());

        return redirect('/ekstra')->with('success','Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $data = Ekstrakurikuler::findOrFail($id);
        $data->delete();

        return redirect('/ekstra')->with('success','Data berhasil dihapus');
    }
}