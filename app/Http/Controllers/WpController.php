<?php

namespace App\Http\Controllers;

use App\Models\Result;
use App\Services\WeightedProduct;

class WpController extends Controller
{
    private function results()
    {
        return Result::with('alternative.supplier')->orderBy('peringkat')->get();
    }

    public function index()
    {
        return view('wp.index', ['crit' => WeightedProduct::criteria(), 'results' => $this->results(), 'th' => WeightedProduct::thresholds()]);
    }

    public function hitung()
    {
        $n = WeightedProduct::calculate();
        return redirect()->route('wp')->with('ok', "Perhitungan WP selesai untuk $n alternatif.");
    }

    public function export()
    {
        $rows = $this->results();
        return response()->streamDownload(function () use ($rows) {
            $f = fopen('php://output', 'w');
            fwrite($f, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
            fputcsv($f, ['Peringkat', 'Kode', 'Kategori', 'Toko/Lapak', 'Vektor S', 'Vektor V', 'Skor (0-1)', 'Label']);
            foreach ($rows as $r) {
                fputcsv($f, [$r->peringkat, $r->alternative->kode, $r->alternative->kategori, $r->alternative->supplier->nama,
                    number_format($r->vektor_s, 6, '.', ''), number_format($r->vektor_v, 6, '.', ''), $r->skor, $r->label]);
            }
            fclose($f);
        }, 'laporan-peringkat-supplier-' . date('Ymd') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function print()
    {
        return view('wp.print', ['crit' => WeightedProduct::criteria(), 'results' => $this->results()]);
    }
}
