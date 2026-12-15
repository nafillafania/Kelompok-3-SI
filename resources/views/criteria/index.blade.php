@extends('layouts.app')
@section('title','Kriteria')
@section('content')
<div class="top"><div><h1>Kriteria & Bobot</h1><p>Total bobot saat ini <b>{{ number_format($criteria->sum('bobot'),2) }}</b> — otomatis dinormalisasi saat dihitung (w = w / Σw).</p></div>
  <a class="btn sun" href="{{ route('kriteria.create') }}">Tambah Kriteria</a></div>
<div class="card scroll"><table>
<tr><th>Kode</th><th>Nama</th><th>Jenis</th><th>Bobot</th><th>Skala</th><th>Justifikasi</th><th>Aksi</th></tr>
@foreach($criteria as $c)<tr><td><b>{{ $c->kode }}</b></td><td>{{ $c->nama }}</td><td><span class="badge {{ $c->jenis=='benefit'?'b-sangat-layak':'b-kurang-layak' }}">{{ $c->jenis }}</span></td>
<td>{{ $c->bobot+0 }}</td><td class="mut">{{ $c->scaleLevels->min('nilai') }}–{{ $c->scaleLevels->max('nilai') }}</td><td class="mut">{{ $c->justifikasi }}</td>
<td><a class="btn sm" href="{{ route('kriteria.edit',$c) }}">Edit</a>
<form class="inline" method="POST" action="{{ route('kriteria.destroy',$c) }}" onsubmit="return confirm('Hapus kriteria {{ $c->nama }}? Nilai penilaiannya ikut terhapus.')">@csrf @method('DELETE')<button class="btn red sm">Hapus</button></form></td></tr>@endforeach
</table></div>
<div class="card"><h2>Batas Label Kelas</h2><p class="mut">Skor 0–1 dari hasil WP diubah menjadi label. Label inilah yang menjadi target pelatihan model.</p>
<form method="POST" action="{{ route('pengaturan') }}" class="row">@csrf
<div><label>Skor ≥ ini = Sangat Layak</label><input name="hi" type="number" step="0.01" value="{{ $hi }}"></div>
<div><label>Skor ≥ ini = Layak (di bawahnya Kurang Layak)</label><input name="lo" type="number" step="0.01" value="{{ $lo }}"></div>
<div style="align-self:end"><button class="btn">Simpan Batas</button></div></form></div>
@endsection
