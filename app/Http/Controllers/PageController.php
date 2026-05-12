<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class PageController extends Controller
{
    public function halo()
    {
        $nama = "Asfa";

        return view('halo', compact('nama'));
    }

    public function profil()
    {
        return "Ini halaman profil";
    }

    public function mahasiswa()
    {
        $data = Mahasiswa::all();

        return view('mahasiswa', compact('data'));
    }

    public function form()
    {
        return view('form');
    }

    public function tambah(Request $request)
    {
        Mahasiswa::create([
            'nama' => $request->nama,
            'nim' => $request->nim
        ]);

        return redirect('/mahasiswa');
    }
    public function update(Request $request, $id)
{
    $mhs = Mahasiswa::find($id);

    $mhs->update([
        'nama' => $request->nama,
        'nim' => $request->nim
    ]);

    return redirect('/mahasiswa');
}

public function hapus($id)
{
    $mhs = Mahasiswa::find($id);

    $mhs->delete();

    return redirect('/mahasiswa');
}
}