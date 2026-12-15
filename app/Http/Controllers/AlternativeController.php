<?php

namespace App\Http\Controllers;

use App\Models\{Alternative, Assessment, Supplier};
use App\Services\WeightedProduct;
use Illuminate\Http\Request;

class AlternativeController extends Controller
{
    public function index()
    {
        return view('alternatives.index', [
            'alts' => Alternative::with(['supplier', 'result', 'assessments'])->orderBy('id')->get(),
            'crit' => WeightedProduct::criteria(),
        ]);
    }

    private function formData(?Alternative $a = null): array
    {
        return [
            'a' => $a ?? new Alternative(),
            'criteria' => \App\Models\Criterion::with('scaleLevels')->orderBy('id')->get(),
            'suppliers' => Supplier::orderBy('nama')->pluck('nama'),
            'nilai' => $a ? $a->assessments->pluck('nilai', 'criterion_id')->all() : [],
        ];
    }

    public function create()
    {
        return view('alternatives.form', $this->formData());
    }

    private function save(Request $request, Alternative $a): void
    {
        $d = $request->validate([
            'kategori' => 'required|string|max:120',
            'supplier' => 'required|string|max:150',
            'nilai' => 'required|array',
            'nilai.*' => 'required|integer|min:1|max:10',
        ]);
        $sup = Supplier::firstOrCreate(['nama' => trim($d['supplier'])]);
        $a->fill(['kategori' => $d['kategori'], 'supplier_id' => $sup->id]);
        if (! $a->exists) {
            $a->kode = 'A' . ((int) Alternative::max('id') + 1);
        }
        $a->save();
        foreach ($d['nilai'] as $cid => $v) {
            Assessment::updateOrCreate(['alternative_id' => $a->id, 'criterion_id' => $cid], ['nilai' => $v]);
        }
        WeightedProduct::calculate();
    }

    public function store(Request $request)
    {
        $this->save($request, new Alternative());
        return redirect()->route('alternatif.index')->with('ok', 'Alternatif ditambahkan & peringkat dihitung ulang.');
    }

    public function edit(Alternative $alternatif)
    {
        return view('alternatives.form', $this->formData($alternatif->load(['assessments', 'supplier'])));
    }

    public function update(Request $request, Alternative $alternatif)
    {
        $this->save($request, $alternatif);
        return redirect()->route('alternatif.index')->with('ok', 'Alternatif diperbarui & peringkat dihitung ulang.');
    }

    public function destroy(Alternative $alternatif)
    {
        $alternatif->delete();
        WeightedProduct::calculate();
        return redirect()->route('alternatif.index')->with('ok', 'Alternatif dihapus.');
    }
}
