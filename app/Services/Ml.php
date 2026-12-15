<?php

namespace App\Services;

use App\Models\Alternative;

/**
 * Dua model klasifikasi ditulis murni PHP (tanpa library eksternal):
 *  - 'tree' : Pohon Keputusan CART (gini)
 *  - 'nn'   : Neural Network Backpropagation (1 hidden layer, sigmoid, softmax + cross-entropy)
 * Alur "SPK -> data berlabel -> model prediksi" mengikuti SASSD [A3] dan [A4][A6].
 */
class Ml
{
    const CLASSES = WeightedProduct::LABELS;

    /* ====================== DATASET ====================== */

    public static function dataset(): array
    {
        $crit = WeightedProduct::criteria();
        $X = $y = $ids = [];
        foreach (Alternative::with(['assessments', 'result'])->orderBy('id')->get() as $a) {
            if (! $a->result) {
                continue;
            }
            $X[] = self::vectorize($a->assessments->pluck('nilai', 'criterion_id')->all(), $crit);
            $y[] = $a->result->label;
            $ids[] = $a->id;
        }
        return ['X' => $X, 'y' => $y, 'ids' => $ids, 'crit' => $crit];
    }

    /** Nilai kriteria -> fitur 0..1 (urutan = urutan kriteria). */
    public static function vectorize(array $values, array $crit): array
    {
        $x = [];
        foreach ($crit as $c) {
            $v = (float) ($values[$c['id']] ?? $c['min']);
            $x[] = $c['max'] > $c['min'] ? ($v - $c['min']) / ($c['max'] - $c['min']) : 0.0;
        }
        return $x;
    }

    /* ====================== SPLIT ====================== */

    public static function split(int $n, float $ratio, int $seed): array
    {
        $idx = range(0, $n - 1);
        mt_srand($seed);
        for ($i = $n - 1; $i > 0; $i--) {
            $j = mt_rand(0, $i);
            [$idx[$i], $idx[$j]] = [$idx[$j], $idx[$i]];
        }
        $cut = (int) round($n * $ratio);
        return [array_slice($idx, 0, $cut), array_slice($idx, $cut)];
    }

    /* ====================== DECISION TREE ====================== */

    public static function gini(array $labels): float
    {
        $n = count($labels);
        if (! $n) {
            return 0.0;
        }
        $s = 0.0;
        foreach (array_count_values($labels) as $c) {
            $s += ($c / $n) ** 2;
        }
        return 1 - $s;
    }

    public static function buildTree(array $X, array $y, array $rows, int $depth = 0, int $max = 6): array
    {
        $labels = array_map(fn ($r) => $y[$r], $rows);
        $counts = array_count_values($labels);
        arsort($counts);
        $n = count($rows);
        $leaf = ['leaf' => true, 'label' => array_key_first($counts), 'dist' => array_map(fn ($c) => $c / $n, $counts)];

        if (count($counts) === 1 || $depth >= $max || $n < 2) {
            return $leaf;
        }

        $bestG = self::gini($labels) - 1e-9;
        $best = null;
        $nf = count($X[$rows[0]]);
        for ($f = 0; $f < $nf; $f++) {
            $vals = array_unique(array_map(fn ($r) => $X[$r][$f], $rows));
            sort($vals);
            for ($k = 0; $k < count($vals) - 1; $k++) {
                $t = ($vals[$k] + $vals[$k + 1]) / 2;
                $L = $R = [];
                foreach ($rows as $r) {
                    if ($X[$r][$f] <= $t) { $L[] = $r; } else { $R[] = $r; }
                }
                $g = (count($L) * self::gini(array_map(fn ($r) => $y[$r], $L))
                    + count($R) * self::gini(array_map(fn ($r) => $y[$r], $R))) / $n;
                if ($g < $bestG) {
                    $bestG = $g;
                    $best = [$f, $t, $L, $R];
                }
            }
        }
        if (! $best) {
            return $leaf;
        }
        [$f, $t, $L, $R] = $best;
        return [
            'leaf' => false, 'f' => $f, 't' => $t,
            'l' => self::buildTree($X, $y, $L, $depth + 1, $max),
            'r' => self::buildTree($X, $y, $R, $depth + 1, $max),
        ];
    }

    public static function predictTree(array $node, array $x): array
    {
        while (! $node['leaf']) {
            $node = $x[$node['f']] <= $node['t'] ? $node['l'] : $node['r'];
        }
        $prob = [];
        foreach (self::CLASSES as $c) {
            $prob[$c] = (float) ($node['dist'][$c] ?? 0);
        }
        return ['label' => $node['label'], 'prob' => $prob];
    }

    /* ====================== BACKPROPAGATION NN ====================== */

    private static function forward(array $m, array $x): array
    {
        $h = [];
        foreach ($m['W1'] as $j => $w) {
            $z = $m['b1'][$j];
            foreach ($w as $i => $wi) { $z += $wi * $x[$i]; }
            $h[$j] = 1 / (1 + exp(-$z));
        }
        $logit = [];
        foreach ($m['W2'] as $k => $w) {
            $z = $m['b2'][$k];
            foreach ($w as $j => $wj) { $z += $wj * $h[$j]; }
            $logit[$k] = $z;
        }
        $mx = max($logit);
        $e = array_map(fn ($z) => exp($z - $mx), $logit);
        $sum = array_sum($e);
        return [$h, array_map(fn ($v) => $v / $sum, $e)];
    }

    public static function trainNN(array $X, array $y, array $rows, int $seed, int $hidden = 10, int $epochs = 1500, float $lr = 0.2): array
    {
        mt_srand($seed);
        $nf = count($X[$rows[0]]);
        $K = count(self::CLASSES);
        $rnd = fn () => (mt_rand() / mt_getrandmax() - 0.5) * 2;
        $m = ['W1' => [], 'b1' => array_fill(0, $hidden, 0.0), 'W2' => [], 'b2' => array_fill(0, $K, 0.0)];
        for ($j = 0; $j < $hidden; $j++) { for ($i = 0; $i < $nf; $i++) { $m['W1'][$j][$i] = $rnd(); } }
        for ($k = 0; $k < $K; $k++)      { for ($j = 0; $j < $hidden; $j++) { $m['W2'][$k][$j] = $rnd(); } }
        $cls = array_flip(self::CLASSES);

        for ($e = 0; $e < $epochs; $e++) {
            foreach ($rows as $r) {
                $x = $X[$r];
                $t = $cls[$y[$r]];
                [$h, $o] = self::forward($m, $x);
                $dO = [];
                for ($k = 0; $k < $K; $k++) { $dO[$k] = $o[$k] - ($k === $t ? 1 : 0); }
                $dH = [];
                for ($j = 0; $j < $hidden; $j++) {
                    $g = 0.0;
                    for ($k = 0; $k < $K; $k++) { $g += $m['W2'][$k][$j] * $dO[$k]; }
                    $dH[$j] = $g * $h[$j] * (1 - $h[$j]);
                }
                for ($k = 0; $k < $K; $k++) {
                    for ($j = 0; $j < $hidden; $j++) { $m['W2'][$k][$j] -= $lr * $dO[$k] * $h[$j]; }
                    $m['b2'][$k] -= $lr * $dO[$k];
                }
                for ($j = 0; $j < $hidden; $j++) {
                    for ($i = 0; $i < $nf; $i++) { $m['W1'][$j][$i] -= $lr * $dH[$j] * $x[$i]; }
                    $m['b1'][$j] -= $lr * $dH[$j];
                }
            }
        }
        return $m;
    }

    public static function predictNN(array $m, array $x): array
    {
        [, $o] = self::forward($m, $x);
        $prob = [];
        foreach (self::CLASSES as $k => $c) { $prob[$c] = $o[$k]; }
        arsort($prob);
        $label = array_key_first($prob);
        return ['label' => $label, 'prob' => array_replace(array_flip(self::CLASSES), $prob)];
    }

    /* ====================== EVALUASI ====================== */

    public static function metrics(array $actual, array $pred): array
    {
        $C = self::CLASSES;
        $cm = array_fill(0, count($C), array_fill(0, count($C), 0));
        $idx = array_flip($C);
        foreach ($actual as $i => $a) { $cm[$idx[$a]][$idx[$pred[$i]]]++; }

        $n = count($actual);
        $ok = 0;
        $per = [];
        $f1s = [];
        foreach ($C as $k => $name) {
            $tp = $cm[$k][$k];
            $ok += $tp;
            $fp = array_sum(array_column($cm, $k)) - $tp;
            $fn = array_sum($cm[$k]) - $tp;
            $p = ($tp + $fp) ? $tp / ($tp + $fp) : 0.0;
            $r = ($tp + $fn) ? $tp / ($tp + $fn) : 0.0;
            $f = ($p + $r) ? 2 * $p * $r / ($p + $r) : 0.0;
            $per[$name] = ['precision' => $p, 'recall' => $r, 'f1' => $f, 'support' => $tp + $fn];
            $f1s[] = $f;
        }
        return [
            'accuracy' => $n ? $ok / $n : 0.0,
            'classes'  => $per,
            'macro_f1' => array_sum($f1s) / count($f1s),
            'confusion' => $cm,
        ];
    }

    /** Latih satu model pada split tertentu lalu evaluasi pada data uji. */
    public static function trainAndEvaluate(string $kind, array $d, float $ratio, int $seed): array
    {
        [$train, $test] = self::split(count($d['y']), $ratio, $seed);
        $model = $kind === 'tree' ? self::buildTree($d['X'], $d['y'], $train) : self::trainNN($d['X'], $d['y'], $train, $seed);

        $env = [
            'kind'  => $kind,
            'model' => $model,
            'crit'  => array_map(fn ($c) => ['id' => $c['id'], 'min' => $c['min'], 'max' => $c['max']], $d['crit']),
        ];
        $actual = $pred = [];
        foreach ($test as $r) {
            $actual[] = $d['y'][$r];
            $pred[] = self::predict($env, $d['X'][$r])['label'];
        }
        return ['env' => $env, 'metrics' => self::metrics($actual, $pred), 'n_train' => count($train), 'n_test' => count($test)];
    }

    public static function predict(array $env, array $x): array
    {
        return $env['kind'] === 'tree' ? self::predictTree($env['model'], $x) : self::predictNN($env['model'], $x);
    }
}
