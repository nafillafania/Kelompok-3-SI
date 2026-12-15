<?php

namespace App\Http\Controllers;

use App\Models\{Alternative, ManualDecision, MlRun};
use App\Services\{Ml, WeightedProduct};
use Illuminate\Http\Request;

class EvaluationController extends Controller
{
    public function index()
    {
        $crit = WeightedProduct::criteria();
        $run = MlRun::where('is_active', true)->first();
        $env = $run ? json_decode($run->model_json, true) : null;

        $rows = [];
        foreach (Alternative::with(['supplier', 'result', 'assessments', 'manual'])->orderBy('id')->get() as $a) {
            $pred = $env ? Ml::predict($env, Ml::vectorize($a->assessments->pluck('nilai', 'criterion_id')->all(), $crit))['label'] : null;
            $rows[] = ['a' => $a, 'wp' => $a->result->label ?? null, 'model' => $pred, 'man' => $a->manual->keputusan ?? null, 'cat' => $a->manual->catatan ?? ''];
        }

        $with = array_filter($rows, fn ($r) => $r['man']);
        $n = count($with);
        $agree = fn ($key) => $n ? round(100 * count(array_filter($with, fn ($r) => $r[$key] === $r['man'])) / $n, 1) : null;

        return view('evaluation.index', [
            'rows' => $rows, 'n' => $n, 'agreeWp' => $agree('wp'), 'agreeModel' => $run ? $agree('model') : null,
            'labels' => WeightedProduct::LABELS, 'run' => $run,
        ]);
    }

    public function store(Request $request)
    {
        $d = $request->validate(['keputusan' => 'array', 'keputusan.*' => 'nullable|in:' . implode(',', WeightedProduct::LABELS), 'catatan' => 'array', 'catatan.*' => 'nullable|string|max:200']);
        foreach (Alternative::pluck('id') as $id) {
            $k = $d['keputusan'][$id] ?? null;
            if ($k) {
                ManualDecision::updateOrCreate(['alternative_id' => $id], ['keputusan' => $k, 'catatan' => $d['catatan'][$id] ?? null]);
            } else {
                ManualDecision::where('alternative_id', $id)->delete();
            }
        }
        return redirect()->route('evaluasi')->with('ok', 'Keputusan narasumber disimpan.');
    }
}
