<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LabController extends Controller
{
    public function index(Request $request)
    {
        $q        = $request->query('q');
        $kategori = $request->query('kategori');
        $kondisi  = $request->query('kondisi');

        $query = Alat::orderBy('kode');

        if ($q) {
            $query->where('nama', 'like', "%{$q}%");
        }
        if ($kategori) {
            $query->where('kategori', $kategori);
        }
        if ($kondisi) {
            $query->where('kondisi', $kondisi);
        }

        $alats     = $query->get();
        $kategoris = Alat::orderBy('kategori')->distinct()->pluck('kategori');
        $kondisis  = ['baik', 'perbaikan', 'rusak'];


        $ringkasan = [
            'Jenis alat'      => Alat::count(),
            'Total unit'      => Alat::sum('jumlah'),
            'Nilai aset'      => 'Rp ' . number_format(Alat::sum(DB::raw('jumlah * harga')), 0, ',', '.'),
            'Rata-rata harga' => 'Rp ' . number_format(Alat::avg('harga'), 0, ',', '.'),
        ];

        $termahal   = Alat::orderByDesc('harga')->first();
        $perKondisi = Alat::pluck('kondisi')->countBy();

        return view('lab.index', compact(
            'alats',
            'kategoris',
            'kondisis',
            'q',
            'kategori',
            'kondisi',
            'ringkasan',
            'termahal',
            'perKondisi'
        ));
    }

    public function show(Alat $alat)
    {
        return view('lab.show', compact('alat'));
    }
}
