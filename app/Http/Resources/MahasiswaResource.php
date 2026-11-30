<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MahasiswaResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        return [
            'dosen_wali' => $this->whenLoaded('dosenWali', fn() => $this->dosenWali?->nama),
            'mata_kuliah' => $this->whenLoaded('mataKuliah', fn() => $this->mataKuliah->map(fn($mk) => [
                'kode' => $mk->kode,
                'nama' => $mk->nama,
                'semester' => $mk->pivot->semester,
                'nilai' => $mk->pivot->nilai,
            ])),
            'ipk' => $this->whenLoaded('mataKuliah', fn() => $this->ipk),   
        ];
    }
}
