<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->string('plat_nomor', 20)->unique();
            $table->string('merek', 100);
            $table->string('tipe', 100);
            $table->year('tahun');
            $table->string('nomor_rangka', 100)->nullable()->unique();
            $table->string('warna', 50)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['merek', 'tipe']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
