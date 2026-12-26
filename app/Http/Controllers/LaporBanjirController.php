<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class LaporBanjirController extends Controller
{
    public function create()
    {
        return view('lapor.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelapor' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'tinggi_genangan' => 'required|numeric|min:0',
            'tanggal_kejadian' => 'required|date',
        ]);

        $laporan = Laporan::create($validated);

        return view('lapor.konfirmasi', compact('laporan'));
    }

    public function index()
    {
        $laporanList = Laporan::orderBy('created_at', 'desc')->get();
        return view('lapor.index', compact('laporanList'));
    }
}
