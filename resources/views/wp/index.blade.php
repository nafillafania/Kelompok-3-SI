@extends('layouts.app')
@section('title','Hasil WP')
@section('content')
<div class="top"><div><h1>Hasil & Peringkat Weighted Product</h1><p>S = Π xⱼ^(±wⱼ) · V = S / ΣS · label dari skor ternormalisasi (≥{{ $th[0] }} Sangat Layak, ≥{{ $th[1] }} Layak).</p></div>
<div class="noprint">
@if(in_array(auth()->user()->role,['admin','penilai']))<form class="inline" method="POST" action="{{ route('wp.hitung') }}">@csrf<button class="btn sun">Hitung Ulang</button></form>@endif
<a class="btn" href="{{ route('wp.export') }}">Ekspor CSV</a> <a class="btn ghost" target="_blank" href="{{ route('wp.print') }}">Cetak / PDF</a></div></div>
<div class="card"><h2>Bobot ternormalisasi</h2><div class="row">
@foreach($crit as $c)<div><b>{{ $c['kode'] }} {{ $c['nama'] }}</b> <span class="mut">({{ $c['type'] }})</span><div class="bar"><i style="width:{{ $c['w']*100 }}%"></i></div><span class="mut">w = {{ number_format($c['w'],4) }} → pangkat {{ $c['type']=='cost' ? '−' : '+' }}</span></div>@endforeach</div></div>
<div class="card"><h2>Sepuluh Nilai Vektor V Teratas</h2><canvas id="ch" height="110" aria-label="Grafik sepuluh nilai vektor V teratas"></canvas></div>
<div class="card scroll"><table><tr><th>Rank</th><th>Kode</th><th>Supplier</th><th>Vektor S</th><th>Vektor V</th><th>Skor</th><th>Label</th></tr>
@foreach($results as $r)<tr><td>{{ $r->peringkat }}</td><td>{{ $r->alternative->kode }}</td>
<td><b>{{ $r->alternative->supplier->nama }}</b><br><span class="mut">{{ $r->alternative->kategori }}</span></td>
<td>{{ number_format($r->vektor_s,4) }}</td><td>{{ number_format($r->vektor_v,6) }}</td><td>{{ number_format($r->skor,3) }}</td>
<td><span class="badge b-{{ Str::slug($r->label) }}">{{ $r->label }}</span></td></tr>@endforeach</table></div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@php $t = $results->take(10); @endphp
<script>new Chart(document.getElementById('ch'),{type:'bar',data:{labels:@json($t->map(fn($r)=>$r->alternative->kode.' '.$r->alternative->supplier->nama)->values()),datasets:[{label:'Vektor V',data:@json($t->map(fn($r)=>(float)$r->vektor_v)->values()),backgroundColor:'#536f8d',borderRadius:3}]},options:{indexAxis:'y',plugins:{legend:{display:false}}}});</script>
@endpush
