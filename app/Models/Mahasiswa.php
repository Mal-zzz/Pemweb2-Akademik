<?php
// app/Models/Mahasiswa.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';
    protected $fillable = ['nim', 'nama', 'angkatan', 'prodi_id', 'dosen_wali_id'];

    public function getRouteKeyName(): string
    {
        return 'nim'; // /mahasiswa/20240001, bukan /mahasiswa/1
    }

    public function prodi(): BelongsTo
    {
        return $this->belongsTo(Prodi::class);
    }

    public function dosenWali(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'dosen_wali_id');
    }

    protected function ipk(): Attribute
    {
        return Attribute::get(function () {
            $dinilai = $this->mataKuliah
                ->filter(fn($mk) => $mk->pivot->nilai != null);

            $sks = $dinilai->sum('sks');

            return $sks
                ? round(
                    $dinilai->sum(fn($mk) => $mk->pivot->bobot * $mk->sks) / $sks,
                    2
                )
                : null;
        });
    }

    public function mataKuliah(): BelongsToMany
    {
        return $this->belongsToMany(MataKuliah::class)
            ->using(Nilai::class)
            ->withPivot('semester', 'nilai')
            ->withTimestamps();
    }




    // Scope
    #[Scope]
    protected function cari(Builder $query, ?string $kata): void
    {
        if ($kata) {
            $query->where('nama', 'like', "%{$kata}%");
        }
    }

    #[Scope]
    protected function diProdi(Builder $query, ?int $prodiId): void
    {
        if ($prodiId) {
            $query->where('prodi_id', $prodiId);
        }
    }

    #[Scope]
    protected function berprestasi(Builder $query, int $batas = 80): void
    {
        $query->denganNilai()->having('rata_nilai', '>=', $batas);
    }

    #[Scope]
    protected function denganNilai(Builder $query): void
    {
        $query->withCount('mataKuliah')
            ->withAvg('mataKuliah as rata_nilai', 'mahasiswa_mata_kuliah.nilai');
    }


    public function ukm(): BelongsToMany
    {
        return $this->belongsToMany(Ukm::class, 'keanggotaan')
            ->withPivot('jabatan', 'bergabung_pada')
            ->withTimestamps();
    }

    #[Scope]
    protected function rangkapUkm(Builder $query): void
    {
        $query->has('ukm', '>=', 2);
    }


}
