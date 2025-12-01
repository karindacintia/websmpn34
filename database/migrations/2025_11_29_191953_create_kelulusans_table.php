<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('kelulusans', function (Blueprint $table) {
        $table->id();
        $table->string('nisn');
        $table->string('nama');
        $table->enum('status', ['LULUS', 'TIDAK LULUS']);
        $table->year('tahun');
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('kelulusans');
    }
};
