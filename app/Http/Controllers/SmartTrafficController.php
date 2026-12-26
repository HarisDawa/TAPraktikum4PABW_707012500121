<?php

namespace App\Http\Controllers;

use App\Models\KategoriLaluLintas;
use App\Models\LaporanLaluLintas;
use Illuminate\Http\Request;

class SmartTrafficController extends Controller
{
    public function index()
    {
        $kategoriList = KategoriLaluLintas::withCount('laporan')->get();
        $laporanList = LaporanLaluLintas::with('kategori')->latest()->get();
        return view('smarttraffic.index', compact('kategoriList', 'laporanList'));
    }

    public function create()
    {
        $kategoriList = KategoriLaluLintas::all();
        return view('smarttraffic.lapor', compact('kategoriList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategori_lalu_lintas,id',
            'nama_pelapor' => 'required|string|max:255',
            'kontak_pelapor' => 'nullable|string|max:50',
            'lokasi_jalan' => 'required|string|max:255',
            'keterangan' => 'required|string',
            'tingkat_kepadatan' => 'required|integer|min:0|max:100',
            'status' => 'nullable|string|max:100',
            'tanggal_laporan' => 'required|date',
        ]);

        $laporan = LaporanLaluLintas::create($validated)->load('kategori');
        return view('smarttraffic.konfirmasi', compact('laporan'));
    }
}
