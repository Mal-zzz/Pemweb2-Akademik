@extends('layouts.app')
 
@section('content')
<h1>Unit Kegiatan Mahasiswa</h1>
 
<form method="GET" action="/ukm">
    <select name="kategori">
        <option value="">Semua kategori</option>
        @foreach ($daftarKategori as $k)
            <option value="{{ $k }}" @selected($kategori === $k)>{{ $k }}</option>
        @endforeach
    </select>
    <button type="submit">Tampilkan</button>
    <a href="/ukm">Reset</a>
</form>
 
<table>
    <thead>
        <tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Anggota</th><th>Ketua</th></tr>
    </thead>
    <tbody>
        @forelse ($ukms as $ukm)
            <tr>
                <td><a href="/ukm/{{ $ukm->kode }}">{{ $ukm->kode }}</a></td>
                <td>{{ $ukm->nama }}</td>
                <td>{{ $ukm->kategori }}</td>
                <td>{{ $ukm->anggota_count }}</td>
                <td>{{ $ukm->anggota->first()?->nama ?? '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="5">Tidak ada UKM pada kategori ini.</td></tr>
        @endforelse
    </tbody>
</table>
 
{{ $ukms->links() }}
@endsection
