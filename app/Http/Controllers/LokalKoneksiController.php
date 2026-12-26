<?php

namespace App\Http\Controllers;

use App\Models\KategoriJasa;
use App\Models\PesananJasa;
use Illuminate\Http\Request;

class LokalKoneksiController extends Controller
{
    public function index()
    {
        $kategoriList = KategoriJasa::withCount('pesanan')->get();
        $pesananList = PesananJasa::with('kategori')->latest()->get();
        return view('lokalkoneksi.index', compact('kategoriList', 'pesananList'));
    }

    public function create()
    {
        $kategoriList = KategoriJasa::all();
        return view('lokalkoneksi.pesan', compact('kategoriList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategori_jasa,id',
            'nama_pemesan' => 'required|string|max:255',
            'kontak_pemesan' => 'nullable|string|max:50',
            'lokasi_alamat' => 'required|string|max:255',
            'keterangan' => 'required|string',
            'estimasi_tarif' => 'required|integer|min:10000',
            'status' => 'nullable|string|max:100',
            'tanggal_pesanan' => 'required|date',
        ]);

        $pesanan = PesananJasa::create($validated)->load('kategori');
        return view('lokalkoneksi.konfirmasi', compact('pesanan'));
    }
}
