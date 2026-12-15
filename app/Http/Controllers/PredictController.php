<?php

namespace App\Http\Controllers;

use App\Models\{Criterion, MlRun};
use App\Services\{Ml, WeightedProduct};
use Illuminate\Http\Request;

class PredictController extends Controller
{
    public function index()
    {
        return view('predict.index', $this->base() + ['out' => null, 'old' => []]);
    }

    private function base(): array
    {
        return [
            'criteria' => Criterion::with('scaleLevels')->orderBy('id')->get(),
            'active' => MlRun::where('is_active', true)->first(),
        ];
    }

    public function run(Request $request)
    {
        $d = $request->validate(['nilai' => 'required|array', 'nilai.*' => 'required|integer|min:1|max:10', 'nama' => 'nullable|string|max:150']);
        $crit = WeightedProduct::criteria();
        $vals = array_map('intval', $d['nilai']);

        $s = WeightedProduct::vectorS($vals, $crit);
        $skor = WeightedProduct::skor($s, $crit);
        $out = ['nama' => $d['nama'] ?? null, 'wp_label' => WeightedProduct::label($skor), 'skor' => $skor, 'pred' => null];

        $run = MlRun::where('is_active', true)->first();
        if ($run) {
            $env = json_decode($run->model_json, true);
            $out['pred'] = Ml::predict($env, Ml::vectorize($vals, $crit)) + ['run' => $run];
        }
        return view('predict.index', $this->base() + ['out' => $out, 'old' => $vals]);
    }
}
