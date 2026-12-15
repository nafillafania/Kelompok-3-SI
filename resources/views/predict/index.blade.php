@extends('layouts.app')
@section('title','Mode Pengguna')
@section('content')
<div class="top"><div><h1>Mode Pengguna</h1><p>Cukup isi nilai kriteria — tanpa bobot. Model memprediksi labelnya.</p></div></div>
<div class="grid g2"><div class="card"><form method="POST" action="{{ route('predict.run') }}">@csrf
<label>Nama toko (opsional)</label><input name="nama" value="{{ $out['nama'] ?? '' }}" placeholder="mis. Toko Sayur Segar">
@foreach($criteria as $c)<label>{{ $c->nama }}</label>
<select name="nilai[{{ $c->id }}]">@foreach($c->scaleLevels as $s)<option value="{{ $s->nilai }}" @selected(($old[$c->id] ?? 3)==$s->nilai)>{{ $s->nilai }} — {{ $s->keterangan }}</option>@endforeach</select>@endforeach
<p><button class="btn sun">Prediksi Label</button></p></form></div>
<div class="card">
@if($out)
  <h2>Hasil untuk {{ $out['nama'] ?: 'supplier ini' }}</h2>
  @if($out['pred'])
    <p class="mut">Prediksi model ({{ $out['pred']['run']->model_name }}, akurasi uji {{ number_format($out['pred']['run']->accuracy*100,1) }}%)</p>
    <div class="big"><span class="badge b-{{ Str::slug($out['pred']['label']) }}" style="font-size:22px">{{ $out['pred']['label'] }}</span></div>
    @foreach($out['pred']['prob'] as $k=>$p)<p style="margin:8px 0 2px"><b>{{ $k }}</b> {{ number_format($p*100,1) }}%</p><div class="bar"><i style="width:{{ $p*100 }}%"></i></div>@endforeach
  @else<div class="err">Belum ada model aktif. Admin perlu melatih model di menu Model Prediksi.</div>@endif
  <hr style="border:0;border-top:1px solid var(--line);margin:16px 0">
  <p class="mut">Pembanding — hitung WP langsung (pakai bobot admin): skor <b>{{ number_format($out['skor'],3) }}</b> → <span class="badge b-{{ Str::slug($out['wp_label']) }}">{{ $out['wp_label'] }}</span></p>
@else<p class="mut">Isi form di kiri lalu klik <b>Prediksi Label</b>. Hasilnya muncul di sini.</p>@endif
</div></div>
@endsection
