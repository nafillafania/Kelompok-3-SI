@extends('layouts.app')
@section('title','Alternatif')
@section('content')
<div class="top"><div><h1>Data Alternatif</h1><p>{{ $alts->count() }} data penilaian supplier. Setiap perubahan otomatis menghitung ulang WP.</p></div>
  <a class="btn sun" href="{{ route('alternatif.create') }}">Tambah Alternatif</a></div>
<div class="card"><input id="q" placeholder="Cari kode, kategori, atau nama toko..." style="margin-bottom:12px" aria-label="Cari alternatif">
<div class="scroll"><table id="tb"><tr><th>Kode</th><th>Kategori</th><th>Toko</th>@foreach($crit as $c)<th>{{ $c['nama'] }}</th>@endforeach<th>Label</th><th>Aksi</th></tr>
@foreach($alts as $a)@php $n = $a->assessments->pluck('nilai','criterion_id'); @endphp
<tr><td><b>{{ $a->kode }}</b></td><td>{{ $a->kategori }}</td><td>{{ $a->supplier->nama }}</td>
@foreach($crit as $c)<td>{{ $n[$c['id']] ?? '-' }}</td>@endforeach
<td>@if($a->result)<span class="badge b-{{ Str::slug($a->result->label) }}">{{ $a->result->label }}</span>@endif</td>
<td style="white-space:nowrap"><a class="btn sm" href="{{ route('alternatif.edit',$a) }}">Edit</a>
<form class="inline" method="POST" action="{{ route('alternatif.destroy',$a) }}" onsubmit="return confirm('Hapus {{ $a->kode }}?')">@csrf @method('DELETE')<button class="btn red sm">Hapus</button></form></td></tr>@endforeach
</table></div></div>
@endsection
@push('scripts')<script>document.getElementById('q').oninput=e=>{const v=e.target.value.toLowerCase();document.querySelectorAll('#tb tr').forEach((r,i)=>{if(i)r.style.display=r.innerText.toLowerCase().includes(v)?'':'none'})}</script>@endpush
