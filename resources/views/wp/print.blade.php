<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Laporan Peringkat Supplier</title>
  <style>
    body{margin:28px;color:#1d2938;font:13px/1.5 "Segoe UI",Arial,sans-serif}
    h2{margin-bottom:6px;color:#1e3857;font-size:20px}
    p{margin:7px 0}
    button{margin-bottom:16px;padding:8px 12px;border:0;border-radius:5px;background:#1e3857;color:white;font:600 13px "Segoe UI",Arial,sans-serif;cursor:pointer}
    table{width:100%;margin-top:16px;border-collapse:collapse}
    th,td{padding:7px 9px;border:1px solid #d5dce5;text-align:left}
    th{background:#f1f4f7;color:#33445a}
    @media print{body{margin:0}.np{display:none}}
  </style>
</head>
<body><button class="np" onclick="window.print()">Cetak / Simpan sebagai PDF</button>
<h2>Laporan Peringkat Supplier Bahan Baku — Weighted Product</h2><p>Dicetak: {{ now()->format('d/m/Y H:i') }} oleh {{ auth()->user()->name }} ({{ auth()->user()->role }})</p>
<p><b>Kriteria:</b> @foreach($crit as $c){{ $c['kode'] }} {{ $c['nama'] }} ({{ $c['type'] }}, w={{ number_format($c['w'],4) }}){{ $loop->last ? '' : '; ' }}@endforeach</p>
<table><tr><th>Rank</th><th>Kode</th><th>Kategori</th><th>Toko</th><th>Vektor S</th><th>Vektor V</th><th>Skor</th><th>Label</th></tr>
@foreach($results as $r)<tr><td>{{ $r->peringkat }}</td><td>{{ $r->alternative->kode }}</td><td>{{ $r->alternative->kategori }}</td><td>{{ $r->alternative->supplier->nama }}</td><td>{{ number_format($r->vektor_s,4) }}</td><td>{{ number_format($r->vektor_v,6) }}</td><td>{{ number_format($r->skor,3) }}</td><td>{{ $r->label }}</td></tr>@endforeach</table></body></html>
