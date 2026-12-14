<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('mahasiswa')->index()->after('password'); // mahasiswa | konselor | admin
            $table->boolean('is_active')->default(true)->after('role');
            $table->string('nim', 30)->nullable()->after('is_active');
            $table->string('prodi', 100)->nullable()->after('nim');
            $table->string('specialty', 120)->nullable()->after('prodi');   // khusus konselor
            $table->text('bio')->nullable()->after('specialty');            // khusus konselor
            $table->boolean('is_available')->default(true)->after('bio');  // konselor: menerima obrolan baru
            $table->string('accent', 9)->default('#a78bfa')->after('is_available');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'is_active', 'nim', 'prodi', 'specialty', 'bio', 'is_available', 'accent']);
        });
    }
};
