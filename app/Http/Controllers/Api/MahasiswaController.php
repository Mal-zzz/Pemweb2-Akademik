<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Http\Resources\MahasiswaResource;
use App\Http\Requests\StoreMahasiswaRequest;
use App\Http\Requests\UpdateMahasiswaRequest;
use App\Http\Requests\IndexMahasiswaRequest;
use App\Http\Resources\TranskripResource;

class MahasiswaController extends Controller
{
    private const DAPAT_DISERTAKAN = ['dosenWali', 'mataKuliah'];

    /** @return list<string> */
    private function relasiDiminta(IndexMahasiswaRequest $request): array
    {
        $diminta = array_filter(explode(',', (string) $request->input('include')));
        return array_values(array_intersect($diminta, self::DAPAT_DISERTAKAN));
    }

    // Nested resource: /mahasiswa/{nim}/transkrip
    public function transkrip(Mahasiswa $mahasiswa)
    {
        $mahasiswa->load('mataKuliah');
        return TranskripResource::collection($mahasiswa->mataKuliah)->additional([
            'mahasiswa' => ['nim' => $mahasiswa->nim, 'nama' => $mahasiswa->nama],
            'ipk' => $mahasiswa->ipk,
        ]);
    }


    public function index(IndexMahasiswaRequest $request)
    {
        $query = Mahasiswa::query()
            ->with(['prodi', ...$this->relasiDiminta($request)])
            ->cari($request->q)
            ->when($request->prodi, fn($q, $kode) => $q->whereRelation(
                'prodi',
                'kode',
                $kode
            ))
            ->when($request->angkatan, fn($q, $tahun) => $q->where('angkatan', $tahun));
        // ?sort=-angkatan,nama -> ORDER BY angkatan DESC, nama ASC
        foreach (explode(',', $request->input('sort', 'nim')) as $kolom) {
            $query->orderBy(ltrim($kolom, '-'), str_starts_with($kolom, '-') ? 'desc' :
                'asc');
        }
        return MahasiswaResource::collection(
            $query->paginate($request->integer('per_page', 10))->withQueryString()
        );
    }


    public function show(IndexMahasiswaRequest $request, Mahasiswa $mahasiswa)
    {
        $mahasiswa->load(['prodi', ...$this->relasiDiminta($request)]);
        return new MahasiswaResource($mahasiswa);
    }

    public function store(StoreMahasiswaRequest $request)
    {
        $mahasiswa = Mahasiswa::create($request->validated())->fresh();

        return (new MahasiswaResource($mahasiswa->load('prodi')))
            ->response()
            ->setStatusCode(201)
            ->header('Location', url('/api/v1/mahasiswa/' . $mahasiswa->nim));
    }

    public function update(UpdateMahasiswaRequest $request, Mahasiswa $mahasiswa)
    {
        $mahasiswa->update($request->validated());
        return new MahasiswaResource($mahasiswa->load('prodi'));
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();
        return response()->noContent(); // 204: berhasil, tidak ada isi
    }
}
