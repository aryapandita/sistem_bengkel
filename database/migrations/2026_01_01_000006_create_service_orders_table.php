<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_orders', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_order', 30)->unique();
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->foreignId('vehicle_id')->constrained('vehicles')->restrictOnDelete();
            $table->foreignId('mechanic_id')->nullable()->constrained('mechanics')->nullOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->text('keluhan');
            $table->text('catatan_mekanik')->nullable();
            $table->enum('status', ['Antre', 'Dikerjakan', 'Selesai', 'Diambil', 'Dibatalkan'])
                ->default('Antre')
                ->index();
            $table->dateTime('tanggal_masuk')->index();
            $table->dateTime('tanggal_selesai')->nullable();
            $table->decimal('total_jasa', 12, 2)->default(0);
            $table->decimal('total_sparepart', 12, 2)->default(0);
            $table->decimal('diskon', 12, 2)->default(0);
            $table->decimal('total_bayar', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_orders');
    }
};
