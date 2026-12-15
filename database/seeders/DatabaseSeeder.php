<?php

namespace Database\Seeders;

use App\Models\{Alternative, Assessment, Criterion, ScaleLevel, Setting, Supplier, User};
use App\Services\WeightedProduct;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---- Akun demo (password: password) ----
        foreach ([
            ['Admin SPK', 'admin@spk.test', 'admin'],
            ['Penilai Lapangan', 'penilai@spk.test', 'penilai'],
            ['Pimpinan Warung', 'pimpinan@spk.test', 'pimpinan'],
        ] as [$n, $e, $r]) {
            User::updateOrCreate(['email' => $e], ['name' => $n, 'password' => 'password', 'role' => $r]);
        }

        // Bobot adalah estimasi kelompok berdasarkan jawaban narasumber.
        $kriteria = [
            ['C1', 'Stok', 'benefit', 0.30, 'Narasumber mengutamakan stok karena bahan harus tersedia sewaktu-waktu saat memasak.',
                ['Sering kosong', 'Kurang', 'Cukup', 'Banyak', 'Selalu tersedia']],
            ['C2', 'Harga', 'cost', 0.25, 'Alasan utama narasumber berbelanja di pasar adalah harga yang lebih murah.',
                ['Sangat murah', 'Murah', 'Standar', 'Mahal', 'Sangat mahal']],
            ['C3', 'Pelayanan', 'benefit', 0.20, 'Pelayanan penjual disebut narasumber sebagai salah satu pertimbangan dan dinilai baik.',
                ['Sangat kurang', 'Kurang', 'Cukup', 'Baik', 'Sangat baik']],
            ['C4', 'Kelengkapan', 'benefit', 0.15, 'Keunggulan pasar menurut narasumber: semua bahan tersedia sekaligus di satu tempat.',
                ['Sangat kurang', 'Kurang', 'Cukup', 'Lengkap', 'Sangat lengkap']],
            ['C5', 'Kualitas', 'benefit', 0.10, 'Narasumber menilai kualitas cukup standar karena prioritasnya harga dan stok.',
                ['Sangat kurang', 'Kurang', 'Cukup', 'Baik', 'Sangat baik']],
        ];
        $cid = [];
        foreach ($kriteria as [$kode, $nama, $jenis, $bobot, $just, $skala]) {
            $c = Criterion::updateOrCreate(['kode' => $kode], compact('nama', 'jenis', 'bobot') + ['justifikasi' => $just]);
            foreach ($skala as $i => $ket) {
                ScaleLevel::updateOrCreate(['criterion_id' => $c->id, 'nilai' => $i + 1], ['keterangan' => $ket]);
            }
            $cid[] = $c->id;
        }

        Setting::write('batas_sangat_layak', 0.65);
        Setting::write('batas_layak', 0.45);

        // DATA SINTETIS untuk pengujian sistem. Ganti dengan data survei asli bila tersedia.
        $data = [
        ['Sayur hijau (kangkung/bayam/sawi)', 'Lapak-01', [4, 1, 2, 3, 3]],
        ['Ayam potong', 'Lapak-02', [5, 4, 4, 5, 5]],
        ['Bumbu segar (bawang/cabai)', 'Lapak-03', [2, 2, 2, 2, 2]],
        ['Beras', 'Lapak-04', [5, 3, 5, 5, 5]],
        ['Ikan segar (lele/kembung/tongkol)', 'Lapak-05', [3, 4, 5, 4, 5]],
        ['Tahu & tempe', 'Lapak-06', [5, 2, 4, 5, 5]],
        ['Minyak goreng & margarin', 'Lapak-07', [4, 1, 2, 2, 3]],
        ['Rempah empon-empon (jahe/kunyit/sereh)', 'Lapak-08', [4, 2, 4, 5, 5]],
        ['Telur ayam & puyuh', 'Lapak-09', [2, 2, 1, 2, 2]],
        ['Daging sapi & tetelan', 'Lapak-10', [3, 4, 5, 4, 5]],
        ['Air galon & bahan minuman', 'Lapak-11', [5, 2, 4, 5, 4]],
        ['Sayur sop & tumis (wortel/kol/buncis)', 'Lapak-01', [5, 3, 4, 5, 5]],
        ['Kecap, saus & sambal', 'Lapak-12', [2, 1, 3, 2, 2]],
        ['Kerupuk & pelengkap', 'Lapak-13', [5, 2, 4, 5, 5]],
        ['Usus & jeroan ayam', 'Lapak-14', [3, 2, 2, 2, 3]],
        ['Mie, bihun & soun', 'Lapak-15', [5, 4, 5, 4, 4]],
        ['Rempah kering (ketumbar/merica/kemiri)', 'Lapak-16', [3, 2, 3, 3, 4]],
        ['Gula, garam & penyedap', 'Lapak-15', [5, 2, 3, 4, 4]],
        ['Sayur asem & lodeh (nangka/labu/kacang)', 'Lapak-17', [5, 3, 5, 5, 5]],
        ['Seafood (cumi/udang)', 'Lapak-18', [4, 3, 3, 4, 4]],
        ['Ayam potong', 'Lapak-19', [2, 2, 2, 2, 2]],
        ['Bumbu segar (bawang/cabai)', 'Lapak-08', [5, 4, 4, 5, 5]],
        ['Tahu & tempe', 'Lapak-20', [3, 2, 5, 4, 4]],
        ['Beras', 'Lapak-07', [2, 1, 2, 1, 2]],
        ['Sayur hijau (kangkung/bayam/sawi)', 'Lapak-17', [5, 2, 4, 5, 5]],
        ['Ikan segar (lele/kembung/tongkol)', 'Lapak-21', [4, 3, 4, 5, 5]],
        ['Minyak goreng & margarin', 'Lapak-22', [5, 3, 4, 4, 4]],
        ['Telur ayam & puyuh', 'Lapak-15', [4, 3, 3, 4, 4]],
        ['Daging sapi & tetelan', 'Lapak-23', [2, 2, 2, 3, 3]],
        ['Rempah empon-empon (jahe/kunyit/sereh)', 'Lapak-03', [2, 2, 2, 2, 2]],
        ['Kecap, saus & sambal', 'Lapak-22', [5, 2, 3, 3, 4]],
        ['Sayur sop & tumis (wortel/kol/buncis)', 'Lapak-24', [2, 1, 2, 2, 2]],
        ['Air galon & bahan minuman', 'Lapak-15', [3, 2, 4, 5, 4]],
        ['Mie, bihun & soun', 'Lapak-22', [5, 3, 5, 5, 4]],
        ['Kerupuk & pelengkap', 'Lapak-12', [3, 1, 2, 3, 3]],
        ['Usus & jeroan ayam', 'Lapak-19', [3, 3, 4, 4, 4]],
        ['Gula, garam & penyedap', 'Lapak-22', [3, 1, 3, 3, 2]],
        ['Rempah kering (ketumbar/merica/kemiri)', 'Lapak-03', [5, 3, 4, 5, 5]],
        ['Ayam potong', 'Lapak-14', [2, 1, 1, 2, 1]],
        ['Sayur asem & lodeh (nangka/labu/kacang)', 'Lapak-25', [4, 2, 4, 5, 4]],
        ['Bumbu segar (bawang/cabai)', 'Lapak-01', [4, 3, 5, 5, 4]],
        ['Tahu & tempe', 'Lapak-22', [4, 1, 3, 3, 4]],
        ['Seafood (cumi/udang)', 'Lapak-05', [3, 4, 4, 5, 5]],
        ['Sayur hijau (kangkung/bayam/sawi)', 'Lapak-24', [2, 1, 2, 2, 2]],
        ['Beras', 'Lapak-22', [3, 4, 4, 5, 4]],
        ['Ikan segar (lele/kembung/tongkol)', 'Lapak-18', [5, 2, 3, 3, 4]],
        ['Minyak goreng & margarin', 'Lapak-15', [4, 2, 5, 4, 5]],
        ['Telur ayam & puyuh', 'Lapak-22', [5, 3, 4, 4, 5]],
        ['Daging sapi & tetelan', 'Lapak-10', [4, 3, 4, 5, 4]],
        ['Rempah empon-empon (jahe/kunyit/sereh)', 'Lapak-16', [3, 3, 5, 4, 4]],
        ['Kecap, saus & sambal', 'Lapak-15', [4, 2, 4, 5, 5]],
        ['Sayur sop & tumis (wortel/kol/buncis)', 'Lapak-25', [3, 2, 5, 4, 4]],
        ['Air galon & bahan minuman', 'Lapak-11', [2, 1, 1, 3, 3]],
        ['Ayam potong', 'Lapak-02', [3, 2, 5, 5, 4]],
        ['Kerupuk & pelengkap', 'Lapak-13', [4, 3, 5, 4, 4]],
        ['Bumbu segar (bawang/cabai)', 'Lapak-17', [4, 3, 3, 4, 4]],
        ['Tahu & tempe', 'Lapak-20', [2, 1, 2, 2, 2]],
        ['Mie, bihun & soun', 'Lapak-07', [2, 1, 3, 2, 2]],
        ['Gula, garam & penyedap', 'Lapak-12', [4, 2, 4, 4, 4]],
        ['Sayur hijau (kangkung/bayam/sawi)', 'Lapak-25', [3, 2, 5, 4, 4]],
        ];
        foreach ($data as $i => [$kategori, $toko, $nilai]) {
            $sup = Supplier::firstOrCreate(['nama' => $toko]);
            $alt = Alternative::updateOrCreate(['kode' => 'A' . ($i + 1)], ['supplier_id' => $sup->id, 'kategori' => $kategori]);
            foreach ($nilai as $k => $v) {
                Assessment::updateOrCreate(['alternative_id' => $alt->id, 'criterion_id' => $cid[$k]], ['nilai' => $v]);
            }
        }

        WeightedProduct::calculate();
    }
}
