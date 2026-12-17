<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Proyek;
use Illuminate\Http\Request;

class ProyekController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'bidang' => 'nullable|integer',
            'tahap' => 'nullable|integer|between:1,4',
            'q' => 'nullable|string|max:80',
        ]);

        $proyek = Proyek::with(['bidang', 'pelaksana', 'ssh'])
            ->withSum(['termin as terserap' => fn ($q) => $q->where('status', 'dibayar')], 'nilai')
            ->when($request->bidang, fn ($q, $v) => $q->where('bidang_id', $v))
            ->when($request->tahap, fn ($q, $v) => $q->where('tahap_aktif', $v))
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('nama', 'like', "%{$s}%")
                ->orWhereHas('pelaksana', fn ($x) => $x->where('nama', 'like', "%{$s}%"))))
            ->orderBy('id')
            ->get();

        return view('proyek.index', [
            'proyek' => $proyek,
            'bidang' => Bidang::orderBy('id')->get(),
            'filter' => $request->only('bidang', 'tahap', 'q'),
        ]);
    }

    public function show(Proyek $proyek)
    {
        $proyek->load(['bidang', 'pelaksana', 'ssh', 'tahap', 'dokumen', 'termin', 'laporan']);

        return view('proyek.show', [
            'proyek' => $proyek,
            'bukti' => $proyek->laporan->whereIn('status', ['terverifikasi', 'ditindaklanjuti']),
            'menunggu' => $proyek->laporan->where('status', 'menunggu')->count(),
        ]);
    }
}
