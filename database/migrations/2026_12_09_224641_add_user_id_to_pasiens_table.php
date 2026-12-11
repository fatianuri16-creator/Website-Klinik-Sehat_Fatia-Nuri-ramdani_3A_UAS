<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom, UNIQUE, dan foreign key sudah dibuat
        // langsung melalui phpMyAdmin.
    }

    public function down(): void
    {
        // Tidak menghapus struktur yang sudah ada
        // karena dibuat sebelum migration tercatat.
    }
};
