<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();           // mahasiswa pemilik
            $table->foreignId('counselor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type', 10)->index();                                       // bot | konselor
            $table->string('title', 120);                                              // judul dari sisi mahasiswa (bisa diedit)
            $table->string('counselor_label', 120)->nullable();                        // judul dari sisi konselor (bisa diedit)
            $table->boolean('is_anonymous')->default(false);
            $table->string('anon_code', 12)->nullable();
            $table->boolean('counselor_hidden')->default(false);                       // konselor menyembunyikan dari inbox
            $table->timestamp('last_message_at')->nullable()->index();
            $table->timestamp('counselor_read_at')->nullable();
            $table->timestamp('user_read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $table->string('sender_type', 10);                                         // user | bot | konselor
            $table->foreignId('sender_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('body');
            $table->boolean('is_urgent')->default(false);
            $table->timestamps();
            $table->index(['conversation_id', 'id']);
        });

        Schema::create('letters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('code', 12)->unique();                                      // identitas anonim yang dilihat konselor
            $table->string('subject', 140);
            $table->text('body');
            $table->string('mood', 20)->nullable();
            $table->string('status', 10)->default('pending')->index();                 // pending | dijawab
            $table->boolean('is_urgent')->default(false);
            $table->text('reply')->nullable();
            $table->foreignId('answered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('answered_at')->nullable();
            $table->timestamp('read_by_user_at')->nullable();
            $table->timestamps();
        });

        Schema::create('mood_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('mood', 20);                                                // senang | tenang | biasa | cemas | sedih | marah
            $table->string('note', 255)->nullable();
            $table->date('logged_on');
            $table->timestamps();
            $table->unique(['user_id', 'logged_on']);
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('mood_logs');
        Schema::dropIfExists('letters');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('conversations');
    }
};
