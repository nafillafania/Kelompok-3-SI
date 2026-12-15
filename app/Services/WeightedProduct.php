<?php

namespace App\Services;

use App\Models\Alternative;
use App\Models\Criterion;
use App\Models\Result;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;

/**
 * Metode Weighted Product (alur mengacu pada Bachriwindi dkk. 2019 [A1]):
 *  1. normalisasi bobot  : w_j = w_j / sum(w)
 *  2. vektor S           : S_i = PROD( x_ij ^ (+w_j) ) untuk benefit, ^(-w_j) untuk cost
 *  3. vektor V           : V_i = S_i / sum(S)
 *  4. peringkat dari V terbesar
 * Tambahan (mengikuti SASSD [A3]): skor ternormalisasi 0-1 dipakai sebagai dasar LABEL kelas
 * untuk melatih model prediksi.
 */
class WeightedProduct
{
    const LABELS = ['Sangat Layak', 'Layak', 'Kurang Layak'];

    /** Daftar kriteria dalam bentuk array sederhana (bobot sudah dinormalisasi). */
    public static function criteria(): array
    {
        $list = Criterion::with('scaleLevels')->orderBy('id')->get();
        $sum = max((float) $list->sum('bobot'), 0.000001);

        return $list->map(function ($c) use ($sum) {
            $n = $c->scaleLevels->pluck('nilai');
            return [
                'id'   => $c->id,
                'kode' => $c->kode,
                'nama' => $c->nama,
                'type' => $c->jenis,
                'w'    => (float) $c->bobot / $sum,
                'min'  => (float) ($n->min() ?? 1),
                'max'  => (float) ($n->max() ?? 5),
            ];
        })->all();
    }

    public static function thresholds(): array
    {
        return [
            (float) Setting::read('batas_sangat_layak', 0.75),
            (float) Setting::read('batas_layak', 0.50),
        ];
    }

    /** Vektor S untuk satu alternatif. $values = [criterion_id => nilai] */
    public static function vectorS(array $values, array $crit): float
    {
        $s = 1.0;
        foreach ($crit as $c) {
            $x = max(1.0, (float) ($values[$c['id']] ?? $c['min']));
            $s *= $x ** ($c['type'] === 'cost' ? -$c['w'] : $c['w']);
        }
        return $s;
    }

    /** Skor 0..1 : posisi S di antara S terburuk dan S terbaik secara teoretis. */
    public static function skor(float $s, array $crit): float
    {
        $best = 1.0;
        $worst = 1.0;
        foreach ($crit as $c) {
            $hi = max(1.0, $c['max']);
            $lo = max(1.0, $c['min']);
            if ($c['type'] === 'cost') {
                $best *= $lo ** -$c['w'];
                $worst *= $hi ** -$c['w'];
            } else {
                $best *= $hi ** $c['w'];
                $worst *= $lo ** $c['w'];
            }
        }
        return $best > $worst ? max(0.0, min(1.0, ($s - $worst) / ($best - $worst))) : 0.0;
    }

    public static function label(float $skor, ?float $hi = null, ?float $lo = null): string
    {
        if ($hi === null || $lo === null) {
            [$hi, $lo] = self::thresholds();
        }
        return $skor >= $hi ? 'Sangat Layak' : ($skor >= $lo ? 'Layak' : 'Kurang Layak');
    }

    /** Hitung ulang seluruh alternatif lalu simpan ke tabel results. */
    public static function calculate(): int
    {
        $crit = self::criteria();
        if (! $crit) {
            Result::query()->delete();
            return 0;
        }
        [$hi, $lo] = self::thresholds();

        $rows = [];
        foreach (Alternative::with('assessments')->orderBy('id')->get() as $a) {
            $s = self::vectorS($a->assessments->pluck('nilai', 'criterion_id')->all(), $crit);
            $rows[] = ['id' => $a->id, 's' => $s, 'skor' => self::skor($s, $crit)];
        }
        $total = array_sum(array_column($rows, 's')) ?: 1;
        usort($rows, fn ($x, $y) => $y['s'] <=> $x['s']);

        DB::transaction(function () use ($rows, $total, $hi, $lo) {
            Result::query()->delete();
            foreach ($rows as $i => $r) {
                Result::create([
                    'alternative_id' => $r['id'],
                    'vektor_s'       => $r['s'],
                    'vektor_v'       => $r['s'] / $total,
                    'skor'           => round($r['skor'], 4),
                    'peringkat'      => $i + 1,
                    'label'          => self::label($r['skor'], $hi, $lo),
                ]);
            }
        });
        return count($rows);
    }
}
