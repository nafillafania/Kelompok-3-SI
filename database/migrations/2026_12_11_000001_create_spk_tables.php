<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('penilai'); // admin | penilai | pimpinan
        });

        Schema::create('criteria', function (Blueprint $t) {
            $t->id();
            $t->string('kode', 10);
            $t->string('nama');
            $t->enum('jenis', ['benefit', 'cost'])->default('benefit');
            $t->decimal('bobot', 8, 4);
            $t->text('justifikasi')->nullable();
            $t->timestamps();
        });

        // Tabel skala penilaian DIPISAH dari tabel penilaian (syarat tugas)
        Schema::create('scale_levels', function (Blueprint $t) {
            $t->id();
            $t->foreignId('criterion_id')->constrained('criteria')->cascadeOnDelete();
            $t->unsignedTinyInteger('nilai');
            $t->string('keterangan');
            $t->unique(['criterion_id', 'nilai']);
        });

        Schema::create('suppliers', function (Blueprint $t) {
            $t->id();
            $t->string('nama')->unique();
            $t->string('kontak')->nullable();
            $t->timestamps();
        });

        Schema::create('alternatives', function (Blueprint $t) {
            $t->id();
            $t->string('kode', 12);
            $t->foreignId('supplier_id')->constrained()->cascadeOnDelete();
            $t->string('kategori');
            $t->timestamps();
        });

        Schema::create('assessments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('alternative_id')->constrained()->cascadeOnDelete();
            $t->foreignId('criterion_id')->constrained('criteria')->cascadeOnDelete();
            $t->unsignedTinyInteger('nilai');
            $t->unique(['alternative_id', 'criterion_id']);
        });

        Schema::create('results', function (Blueprint $t) {
            $t->id();
            $t->foreignId('alternative_id')->unique()->constrained()->cascadeOnDelete();
            $t->decimal('vektor_s', 16, 8);
            $t->decimal('vektor_v', 16, 8);
            $t->decimal('skor', 8, 4);
            $t->unsignedInteger('peringkat');
            $t->string('label');
        });

        Schema::create('ml_runs', function (Blueprint $t) {
            $t->id();
            $t->string('model'); // tree | nn
            $t->unsignedTinyInteger('split_train'); // 70 | 80
            $t->unsignedInteger('random_state');
            $t->unsignedInteger('n_train');
            $t->unsignedInteger('n_test');
            $t->float('accuracy');
            $t->json('metrics');
            $t->json('confusion');
            $t->longText('model_json');
            $t->boolean('is_active')->default(false);
            $t->timestamps();
        });

        Schema::create('manual_decisions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('alternative_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('keputusan');
            $t->string('catatan')->nullable();
            $t->timestamps();
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->string('key')->primary();
            $t->string('value');
        });
    }

    public function down(): void
    {
        foreach (['settings', 'manual_decisions', 'ml_runs', 'results', 'assessments', 'alternatives', 'suppliers', 'scale_levels', 'criteria'] as $tbl) {
            Schema::dropIfExists($tbl);
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};
