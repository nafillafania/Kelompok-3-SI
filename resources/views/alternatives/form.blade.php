@extends('layouts.app')
@section('title','Form Alternatif')
@section('content')
<div class="top"><h1>{{ $a->exists ? 'Edit '.$a->kode : 'Tambah Alternatif' }}</h1><a class="btn ghost" href="{{ route('alternatif.index') }}">Kembali</a></div>
<div class="card"><form method="POST" action="{{ $a->exists ? route('alternatif.update',$a) : route('alternatif.store') }}">@csrf @if($a->exists) @method('PUT') @endif
<div class="row"><div><label>Kategori bahan</label><input name="kategori" value="{{ old('kategori',$a->kategori) }}" required></div>
<div><label>Nama toko / lapak</label><input name="supplier" list="sup" value="{{ old('supplier',$a->supplier->nama ?? '') }}" required><datalist id="sup">@foreach($suppliers as $s)<option value="{{ $s }}">@endforeach</datalist></div></div>
<h2 style="margin-top:18px">Penilaian per kriteria</h2><div class="row">
@foreach($criteria as $c)<div><label>{{ $c->kode }} · {{ $c->nama }} <span class="mut">({{ $c->jenis }})</span></label>
<select name="nilai[{{ $c->id }}]" required>@foreach($c->scaleLevels as $s)<option value="{{ $s->nilai }}" @selected(old('nilai.'.$c->id, $nilai[$c->id] ?? 3)==$s->nilai)>{{ $s->nilai }} — {{ $s->keterangan }}</option>@endforeach</select></div>@endforeach</div>
<p><button class="btn">Simpan</button></p></form></div>
@endsection
