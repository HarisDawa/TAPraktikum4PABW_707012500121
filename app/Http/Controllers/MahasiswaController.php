<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function form()
    {
        return view('form');
    }

    public function simpan(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:mahasiswa,email',
            'jurusan' => 'required|string|max:255',
            'umur' => 'required|integer|min:15|max:80',
        ]);

        Mahasiswa::create($validated);

        return 'Data mahasiswa berhasil disimpan!';
    }

    public function daftar()
    {
        $data = Mahasiswa::all();
        return view('mahasiswa', ['mahasiswa' => $data]);
    }
}
