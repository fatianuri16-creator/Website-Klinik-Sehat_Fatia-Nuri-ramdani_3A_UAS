
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            // Relasi dengan akun pengunjung
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Relasi dengan dokter
            $table->foreignId('dokter_id')
                ->constrained('dokters')
                ->cascadeOnDelete();

            // Relasi dengan jadwal dokter
            $table->foreignId('jadwal_dokter_id')
                ->constrained('jadwal_dokters')
                ->cascadeOnDelete();

            // Data pemesanan
            $table->string('nama_pasien');
            $table->string('no_hp', 20);
            $table->date('tanggal_booking');
            $table->text('keluhan')->nullable();

            // Status pemesanan
            $table->string('status')->default('Menunggu');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
