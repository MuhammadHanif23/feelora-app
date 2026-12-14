<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Integrasi n8n dihapus, jadi tabel log webhook tidak dipakai lagi. */
    public function up(): void
    {
        Schema::dropIfExists('webhook_logs');
    }

    public function down(): void
    {
        //
    }
};
