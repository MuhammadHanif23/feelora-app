<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('degree', 40)->nullable()->after('specialty');          // gelar, mis. "M.Psi" / "S.Psi"
            $table->string('education', 160)->nullable()->after('degree');        // pendidikan terakhir
            $table->text('certifications')->nullable()->after('education');        // satu sertifikasi per baris
            $table->boolean('is_verified')->default(false)->after('certifications'); // diverifikasi admin
        });

        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();                 // mahasiswa pemberi nilai
            $table->foreignId('counselor_id')->constrained('users')->cascadeOnDelete();
            $table->string('ratable_type', 12);                                              // letter | conversation
            $table->unsignedBigInteger('ratable_id');
            $table->unsignedTinyInteger('stars');                                            // 1..5
            $table->string('comment', 255)->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'ratable_type', 'ratable_id']);
            $table->index('counselor_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ratings');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['degree', 'education', 'certifications', 'is_verified']);
        });
    }
};