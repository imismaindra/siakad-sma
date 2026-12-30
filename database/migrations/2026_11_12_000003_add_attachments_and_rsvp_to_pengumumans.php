<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengumumans', function (Blueprint $table) {
            $table->dateTime('acara_pada')->nullable();
            $table->dateTime('batas_respons_pada')->nullable();
        });

        Schema::create('pengumuman_lampirans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengumuman_id')->constrained('pengumumans')->cascadeOnDelete();
            $table->string('nama');
            $table->string('path');
            $table->unsignedBigInteger('ukuran');
            $table->timestamps();
        });

        Schema::create('pengumuman_respons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengumuman_id')->constrained('pengumumans')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->boolean('hadir');
            $table->timestamps();
            $table->unique(['pengumuman_id', 'user_id'], 'pengumuman_respons_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumuman_respons');
        Schema::dropIfExists('pengumuman_lampirans');

        Schema::table('pengumumans', function (Blueprint $table) {
            $table->dropColumn(['acara_pada', 'batas_respons_pada']);
        });
    }
};
