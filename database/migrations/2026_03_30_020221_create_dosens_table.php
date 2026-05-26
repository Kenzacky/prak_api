<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('dosens', function (Blueprint $table) {
        $table->id(); // Ini Primary Key
        $table->string('nidn')->unique(); // Kolom NIDN (Nomor Induk Dosen)
        $table->string('nama');           // Kolom Nama Dosen
        $table->string('matkul');         // Kolom Mata Kuliah
        $table->timestamps();             // Kolom created_at & updated_at
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dosens');
    }
};
