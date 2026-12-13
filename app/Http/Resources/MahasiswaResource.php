<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MahasiswaResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        return [
            'nim' => $this->nim,
            'nama' => $this->nama,
            'angkatan' => $this->angkatan,
            'status' => $this->status,
            'prodi' => $this->whenLoaded('prodi', fn() => [
                'kode' => $this->prodi->kode,
                'nama' => $this->prodi->nama,
            ]),
            // dosen_wali, mata_kuliah, ipk dari Pertemuan 10
        ];
    }
}
