<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Mapel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GuruController extends Controller
{
    public function index()
    {
        $guru = Guru::with('mapel')->get();

        return view('guru.index', compact('guru'));
    }

    public function create()
    {
        $mapel = Mapel::all();

        return view('guru.create', compact('mapel'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|unique:tbl_guru,nip',
            'nama_guru' => 'required|string|max:255',
            'id_mapel' => 'required|exists:tbl_mapel,id_mapel',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required|string',
        ]);

        Guru::create($request->only([
            'nip',
            'nama_guru',
            'id_mapel',
            'jenis_kelamin',
            'alamat',
        ]));

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $guru = Guru::findOrFail($id);
        $mapel = Mapel::all();

        return view('guru.edit', compact('guru', 'mapel'));
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);

        $request->validate([
            'nip' => [
                'required',
                Rule::unique('tbl_guru', 'nip')->ignore($guru->id_guru, 'id_guru'),
            ],
            'nama_guru' => 'required|string|max:255',
            'id_mapel' => 'required|exists:tbl_mapel,id_mapel',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required|string',
        ]);

        $guru->update($request->only([
            'nip',
            'nama_guru',
            'id_mapel',
            'jenis_kelamin',
            'alamat',
        ]));

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil diperbarui!');
    }
}
