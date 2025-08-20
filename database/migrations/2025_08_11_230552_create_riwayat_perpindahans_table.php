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
    Schema::create('riwayat_perpindahans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('santri_id')->constrained('santris')->onDelete('cascade');
        $table->foreignId('kamar_asal_id')->nullable()->constrained('kamars')->onDelete('set null');
        $table->foreignId('kamar_tujuan_id')->nullable()->constrained('kamars')->onDelete('set null');
        $table->foreignId('dipindahkan_oleh')->nullable()->constrained('users')->nullOnDelete();

        $table->timestamp('waktu_pindah')->useCurrent();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_perpindahans');
    }
};
