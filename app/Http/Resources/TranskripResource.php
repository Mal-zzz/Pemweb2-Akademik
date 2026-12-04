<?php

namespace App\Http\Resources;

use App\Models\Nilai;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TranskripResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'kode' => $this->kode,
            'nama' => $this->nama,
            'sks' => $this->sks,
            // whenPivotLoaded: kolom pivot ikut bila datang lewat relasi many-to-many
            'semester' => $this->whenPivotLoaded(Nilai::class, fn () => $this->pivot->semester),
            'nilai' => $this->whenPivotLoaded(Nilai::class, fn () => $this->pivot->nilai),
            'huruf' => $this->whenPivotLoaded(Nilai::class, fn () => $this->pivot->huruf),
        ];
    }
}
