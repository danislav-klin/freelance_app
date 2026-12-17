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
        Schema::create('tutor_invitations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tutor_candidate_id')
                ->constrained('tutor_candidates')
                ->cascadeOnDelete();

            // Храним хеш токена, который будет в ссылке, а не сам токен.
            $table->string('token_hash', 64)->unique();

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('expires_at');
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('revoked_at')->nullable();

            $table->timestamps();

            $table->index(['tutor_candidate_id', 'expires_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tutor_invitations');
    }
};
