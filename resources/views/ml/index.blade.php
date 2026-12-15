@extends('layouts.app')
@section('title','Model Prediksi')
@section('content')
<div class="top"><div><h1>Model Prediksi</h1><p>Hasil SPK WP ({{ $nData }} data berlabel) dipakai melatih Pohon Keputusan & Backpropagation, mengikuti alur SASSD [A3].</p></div></div>
@if(auth()->user()->role==='admin')
<div class="card noprint"><h2>Latih & Bandingkan Model</h2>
<form method="POST" action="{{ route('ml.train') }}" class="row">@csrf
<div><label>NIM (opsional, untuk autoisi)</label><input id="nim" placeholder="mis. 230605110123"></div>
<div><label>random_state</label><input id="rs" name="random_state" type="number" value="{{ old('random_state',42) }}" required></div>
<div><label>Split train:test</label><select id="sp" name="split"><option value="all">Keduanya (70:30 & 80:20)</option><option value="70">70:30</option><option value="80">80:20</option></select></div>
<div style="align-self:end"><button class="btn sun">▶ Latih Sekarang</button></div></form>
<p class="mut">Aturan NIM: random_state = 3 digit terakhir; digit terakhir genap → 70:30, ganjil → 80:20.</p>
<form method="POST" action="{{ route('ml.clear') }}" onsubmit="return confirm('Hapus semua riwayat pelatihan?')">@csrf @method('DELETE')<button class="btn red sm">Hapus riwayat</button></form></div>
@endif
@if($runs->count())
<div class="card scroll"><h2>Perbandingan Model</h2><table><thead><tr><th>#</th><th>Model</th><th>Split</th><th>random_state</th><th>Train/Test</th><th>Akurasi</th><th>Macro-F1</th><th>Status</th></tr></thead><tbody>
@foreach($runs as $r)<tr class="{{ $r->is_active?'act':'' }}"><td>{{ $r->id }}</td><td>{{ $r->model_name }}</td><td>{{ $r->split_train }}:{{ 100-$r->split_train }}</td><td>{{ $r->random_state }}</td><td>{{ $r->n_train }}/{{ $r->n_test }}</td>
<td><b>{{ number_format($r->accuracy*100,1) }}%</b></td><td>{{ number_format($r->metrics['macro_f1'],3) }}</td>
<td>@if($r->is_active)<span class="badge b-sangat-layak">AKTIF</span>@elseif(auth()->user()->role==='admin')<form class="inline" method="POST" action="{{ route('ml.activate',$r) }}">@csrf<button class="btn sm ghost">Jadikan aktif</button></form>@endif</td></tr>@endforeach
</tbody></table></div>
<div class="grid g2">@foreach($runs as $r)
<div class="card {{ $r->is_active?'act':'' }}"><h2>#{{ $r->id }} {{ $r->model_name }} · {{ $r->split_train }}:{{ 100-$r->split_train }}</h2>
<p class="mut">Confusion matrix (baris = aktual, kolom = prediksi)</p>
<table class="cm"><tr><th></th>@foreach($classes as $c)<th>{{ $c }}</th>@endforeach</tr>
@foreach($classes as $i=>$c)<tr><th>{{ $c }}</th>@foreach($classes as $j=>$_)<td class="{{ $i==$j?'d':'' }}">{{ $r->confusion[$i][$j] }}</td>@endforeach</tr>@endforeach</table>
<table style="margin-top:10px"><tr><th>Kelas</th><th>Precision</th><th>Recall</th><th>F1</th><th>n</th></tr>
@foreach($r->metrics['classes'] as $k=>$m)<tr><td>{{ $k }}</td><td>{{ number_format($m['precision'],3) }}</td><td>{{ number_format($m['recall'],3) }}</td><td>{{ number_format($m['f1'],3) }}</td><td>{{ $m['support'] }}</td></tr>@endforeach</table></div>
@endforeach</div>
@else<div class="card">Belum ada model. @if(auth()->user()->role==='admin')Klik <b>Latih Sekarang</b> di atas.@else Minta admin melatih model.@endif</div>@endif
@endsection
@push('scripts')<script>
const nim=document.getElementById('nim');if(nim)nim.oninput=()=>{const d=nim.value.replace(/\D/g,'');if(d.length>=4){document.getElementById('rs').value=parseInt(d.slice(-3),10);document.getElementById('sp').value=(parseInt(d.slice(-1))%2===0)?'70':'80'}}</script>@endpush
