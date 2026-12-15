<?php

namespace App\Http\Controllers;

use App\Models\{Alternative, Assessment, Criterion, ScaleLevel, Setting};
use App\Services\WeightedProduct;
use Illuminate\Http\Request;

class CriterionController extends Controller
{
    private function rules(): array
    {
        return [
            'kode' => 'required|string|max:10',
            'nama' => 'required|string|max:100',
            'jenis' => 'required|in:benefit,cost',
            'bobot' => 'required|numeric|gt:0|max:100',
            'justifikasi' => 'nullable|string|max:500',
        ];
    }

    public function index()
    {
        $criteria = Criterion::with('scaleLevels')->orderBy('id')->get();
        [$hi, $lo] = WeightedProduct::thresholds();
        return view('criteria.index', compact('criteria', 'hi', 'lo'));
    }

    public function create()
    {
        return view('criteria.form', ['c' => new Criterion(['jenis' => 'benefit'])]);
    }

    public function store(Request $request)
    {
        $c = Criterion::create($request->validate($this->rules()));
        foreach (['Sangat kurang', 'Kurang', 'Cukup', 'Baik', 'Sangat baik'] as $i => $ket) {
            ScaleLevel::create(['criterion_id' => $c->id, 'nilai' => $i + 1, 'keterangan' => $ket]);
        }
        // alternatif yang sudah ada diberi nilai awal netral (3) agar sistem tetap bisa menghitung
        foreach (Alternative::pluck('id') as $aid) {
            Assessment::create(['alternative_id' => $aid, 'criterion_id' => $c->id, 'nilai' => 3]);
        }
        WeightedProduct::calculate();
        return redirect()->route('kriteria.edit', $c)->with('ok', 'Kriteria ditambahkan. Atur skala dan nilai tiap alternatif (default 3) sesuai kebutuhan.');
    }

    public function edit(Criterion $kriteria)
    {
        return view('criteria.form', ['c' => $kriteria->load('scaleLevels')]);
    }

    public function update(Request $request, Criterion $kriteria)
    {
        $kriteria->update($request->validate($this->rules()));
        WeightedProduct::calculate();
        return redirect()->route('kriteria.index')->with('ok', 'Kriteria diperbarui & peringkat dihitung ulang.');
    }

    public function destroy(Criterion $kriteria)
    {
        $kriteria->delete();
        WeightedProduct::calculate();
        return redirect()->route('kriteria.index')->with('ok', 'Kriteria dihapus & peringkat dihitung ulang.');
    }

    public function storeScale(Request $request, Criterion $kriteria)
    {
        $d = $request->validate(['nilai' => 'required|integer|min:1|max:10', 'keterangan' => 'required|string|max:100']);
        ScaleLevel::updateOrCreate(['criterion_id' => $kriteria->id, 'nilai' => $d['nilai']], ['keterangan' => $d['keterangan']]);
        WeightedProduct::calculate();
        return back()->with('ok', 'Skala disimpan.');
    }

    public function destroyScale(ScaleLevel $skala)
    {
        if (ScaleLevel::where('criterion_id', $skala->criterion_id)->count() <= 2) {
            return back()->withErrors(['skala' => 'Minimal harus ada 2 level skala.']);
        }
        $skala->delete();
        WeightedProduct::calculate();
        return back()->with('ok', 'Level skala dihapus.');
    }

    public function settings(Request $request)
    {
        $d = $request->validate(['hi' => 'required|numeric|between:0,1', 'lo' => 'required|numeric|between:0,1|lt:hi']);
        Setting::write('batas_sangat_layak', $d['hi']);
        Setting::write('batas_layak', $d['lo']);
        WeightedProduct::calculate();
        return back()->with('ok', 'Batas label disimpan & label dihitung ulang. Latih ulang model agar sesuai.');
    }
}
