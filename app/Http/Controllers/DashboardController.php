<?php

namespace App\Http\Controllers;

use App\Models\{Alternative, Criterion, MlRun, Result, Supplier};
use App\Services\WeightedProduct;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $dist = Result::select('label', DB::raw('count(*) as n'))->groupBy('label')->pluck('n', 'label')->all();
        return view('dashboard', [
            'nAlt'   => Alternative::count(),
            'nCrit'  => Criterion::count(),
            'nSup'   => Supplier::count(),
            'dist'   => array_replace(array_fill_keys(WeightedProduct::LABELS, 0), $dist),
            'top'    => Result::with('alternative.supplier')->orderBy('peringkat')->limit(5)->get(),
            'active' => MlRun::where('is_active', true)->first(),
        ]);
    }
}
