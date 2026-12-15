<?php

namespace App\Http\Controllers;

use App\Models\MlRun;
use App\Services\Ml;
use Illuminate\Http\Request;

class MlController extends Controller
{
    public function index()
    {
        $runs = MlRun::orderByDesc('id')->limit(12)->get();
        return view('ml.index', ['runs' => $runs, 'classes' => Ml::CLASSES, 'nData' => \App\Models\Result::count()]);
    }

    public function train(Request $request)
    {
        $d = $request->validate(['random_state' => 'required|integer|min:0|max:99999', 'split' => 'required|in:all,70,80']);
        $data = Ml::dataset();
        if (count($data['y']) < 20) {
            return back()->withErrors(['split' => 'Data terlalu sedikit untuk dilatih (minimal 20 alternatif).']);
        }

        $created = [];
        foreach (['tree', 'nn'] as $kind) {
            foreach ($d['split'] === 'all' ? [70, 80] : [(int) $d['split']] as $pct) {
                $r = Ml::trainAndEvaluate($kind, $data, $pct / 100, (int) $d['random_state']);
                $created[] = MlRun::create([
                    'model' => $kind, 'split_train' => $pct, 'random_state' => $d['random_state'],
                    'n_train' => $r['n_train'], 'n_test' => $r['n_test'],
                    'accuracy' => $r['metrics']['accuracy'],
                    'metrics' => ['classes' => $r['metrics']['classes'], 'macro_f1' => $r['metrics']['macro_f1']],
                    'confusion' => $r['metrics']['confusion'],
                    'model_json' => json_encode($r['env']),
                ]);
            }
        }
        if (! MlRun::where('is_active', true)->exists()) {
            collect($created)->sortByDesc('accuracy')->first()->update(['is_active' => true]);
        }
        return redirect()->route('ml')->with('ok', count($created) . ' model selesai dilatih & dievaluasi.');
    }

    public function activate(MlRun $run)
    {
        MlRun::query()->update(['is_active' => false]);
        $run->update(['is_active' => true]);
        return back()->with('ok', 'Model #' . $run->id . ' sekarang dipakai di Mode Pengguna.');
    }

    public function clear()
    {
        MlRun::query()->delete();
        return back()->with('ok', 'Riwayat pelatihan dihapus.');
    }
}
