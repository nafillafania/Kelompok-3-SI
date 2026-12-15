@extends('layouts.app')
@section('title','Form Kriteria')
@section('content')
<div class="top"><h1>{{ $c->exists ? 'Edit' : 'Tambah' }} Kriteria</h1><a class="btn ghost" href="{{ route('kriteria.index') }}">Kembali</a></div>
<div class="card"><form method="POST" action="{{ $c->exists ? route('kriteria.update',$c) : route('kriteria.store') }}">@csrf @if($c->exists) @method('PUT') @endif
<div class="row"><div><label>Kode</label><input name="kode" value="{{ old('kode',$c->kode) }}" required></div>
<div><label>Nama kriteria</label><input name="nama" value="{{ old('nama',$c->nama) }}" required></div>
<div><label>Jenis</label><select name="jenis"><option value="benefit" @selected(old('jenis',$c->jenis)=='benefit')>Benefit (makin besar makin baik)</option><option value="cost" @selected(old('jenis',$c->jenis)=='cost')>Cost (makin kecil makin baik)</option></select></div>
<div><label>Bobot</label><input name="bobot" type="number" step="0.0001" value="{{ old('bobot',$c->bobot) }}" required></div></div>
<label>Justifikasi (dari narasumber)</label><textarea name="justifikasi" rows="3">{{ old('justifikasi',$c->justifikasi) }}</textarea>
<p><button class="btn">Simpan</button></p></form></div>
@if($c->exists)
<div class="card"><h2>Skala Penilaian {{ $c->nama }}</h2>
<table><tr><th>Nilai</th><th>Keterangan</th><th>Aksi</th></tr>
@foreach($c->scaleLevels as $s)<tr><td><b>{{ $s->nilai }}</b></td><td>{{ $s->keterangan }}</td><td>
<form class="inline" method="POST" action="{{ route('skala.destroy',$s) }}" onsubmit="return confirm('Hapus level ini?')">@csrf @method('DELETE')<button class="btn red sm">Hapus</button></form></td></tr>@endforeach</table>
<form method="POST" action="{{ route('skala.store',$c) }}" class="row" style="margin-top:12px">@csrf
<div><label>Nilai (angka)</label><input type="number" name="nilai" min="1" max="10" required></div>
<div><label>Keterangan</label><input name="keterangan" required></div>
<div style="align-self:end"><button class="btn sun">Tambah / Ubah Level</button></div></form></div>
@endif
@endsection
