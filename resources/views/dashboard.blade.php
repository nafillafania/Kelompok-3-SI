@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<div class="top"><div><h1>Dashboard</h1><p>Ringkasan sistem pemilihan supplier bahan baku.</p></div></div>
<div class="grid g4" style="margin-bottom:18px">
  <div class="stat"><b>{{ $nAlt }}</b><span>Data alternatif</span></div>
  <div class="stat"><b>{{ $nSup }}</b><span>Toko/lapak supplier</span></div>
  <div class="stat"><b>{{ $nCrit }}</b><span>Kriteria</span></div>
  <div class="stat"><b>{{ $active ? number_format($active->accuracy*100,1).'%' : '—' }}</b><span>Akurasi model aktif {{ $active ? '('.$active->model_name.')' : '' }}</span></div>
</div>
<div class="grid g2">
  <div class="card"><h2>Sebaran Label Hasil WP</h2><canvas id="dist" height="200" aria-label="Grafik sebaran label hasil WP"></canvas></div>
  <div class="card"><h2>Lima Supplier Teratas</h2>
    <table><tr><th>#</th><th>Supplier</th><th>Skor</th><th>Label</th></tr>
    @foreach($top as $r)<tr><td>{{ $r->peringkat }}</td><td><b>{{ $r->alternative->supplier->nama }}</b><br><span class="mut">{{ $r->alternative->kategori }}</span></td><td>{{ number_format($r->skor,3) }}</td><td><span class="badge b-{{ Str::slug($r->label) }}">{{ $r->label }}</span></td></tr>@endforeach
    </table><p style="margin:14px 0 0"><a class="btn ghost sm" href="{{ route('wp') }}">Lihat semua peringkat</a></p></div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>new Chart(document.getElementById('dist'),{type:'doughnut',data:{labels:@json(array_keys($dist)),datasets:[{data:@json(array_values($dist)),backgroundColor:['#315d85','#a9b5c3','#8296aa'],borderWidth:1,borderColor:'#fff'}]},options:{plugins:{legend:{position:'bottom'}},cutout:'68%'}});</script>
@endpush
