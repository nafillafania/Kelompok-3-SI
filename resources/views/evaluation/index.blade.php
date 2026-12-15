@extends('layouts.app')
@section('title','Evaluasi')
@section('content')
<div class="top"><div><h1>Evaluasi vs Keputusan Narasumber</h1><p>Isi keputusan manual narasumber minimal untuk 10 alternatif, lalu lihat kecocokannya dengan WP dan model aktif.</p></div></div>
<div class="grid g4" style="margin-bottom:18px">
 <div class="stat"><b>{{ $n }}</b><span>Data diisi narasumber {{ $n<10?'(minimal 10)':'(memenuhi jumlah minimum)' }}</span></div>
 <div class="stat"><b>{{ $agreeWp!==null ? $agreeWp.'%' : '—' }}</b><span>Cocok: WP vs narasumber</span></div>
 <div class="stat"><b>{{ $agreeModel!==null ? $agreeModel.'%' : '—' }}</b><span>Cocok: Model {{ $run ? '#'.$run->id : '' }} vs narasumber</span></div></div>
@php $can = in_array(auth()->user()->role,['admin','penilai']); @endphp
<form method="POST" action="{{ route('evaluasi.store') }}">@csrf
<div class="card scroll"><table><thead><tr><th>Kode</th><th>Supplier</th><th>Label WP</th><th>Prediksi Model</th><th>Keputusan Narasumber</th><th>Catatan</th><th>Cocok?</th></tr></thead><tbody>
@foreach($rows as $r)@php $id=$r['a']->id; @endphp<tr><td>{{ $r['a']->kode }}</td><td><b>{{ $r['a']->supplier->nama }}</b><br><span class="mut">{{ $r['a']->kategori }}</span></td>
<td>@if($r['wp'])<span class="badge b-{{ Str::slug($r['wp']) }}">{{ $r['wp'] }}</span>@endif</td>
<td>@if($r['model'])<span class="badge b-{{ Str::slug($r['model']) }}">{{ $r['model'] }}</span>@endif</td>
<td>@if($can)<select name="keputusan[{{ $id }}]"><option value="">—</option>@foreach($labels as $l)<option @selected($r['man']==$l)>{{ $l }}</option>@endforeach</select>@else{{ $r['man'] ?? '—' }}@endif</td>
<td>@if($can)<input name="catatan[{{ $id }}]" value="{{ $r['cat'] }}">@else{{ $r['cat'] }}@endif</td>
<td>@if($r['man']) WP {{ $r['wp']==$r['man']?'Cocok':'Tidak cocok' }} @if($r['model']) · Model {{ $r['model']==$r['man']?'Cocok':'Tidak cocok' }}@endif @endif</td></tr>@endforeach
</tbody></table></div>
@if($can)<button class="btn sun">Simpan Keputusan Narasumber</button>@endif
</form>
@endsection
