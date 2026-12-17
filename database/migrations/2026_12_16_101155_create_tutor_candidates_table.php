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
        Schema::create('tutor_candidates', function (Blueprint $table) {
            $table->id();

            // Личные данные кандидата. Аккаунт users пока не создаём.
            $table->string('first_name', 100);
            $table->string('middle_name', 100)->nullable();
            $table->string('last_name', 100);

            // Контактные данные для связи по анкете и приглашению.
            $table->string('email')->index();
            $table->string('phone', 30)->nullable();
            $table->date('birth_date');
            // Местоположение.
            $table->string('city', 150)->nullable();
            $table->string('region', 150)->nullable();
            $table->string('timezone', 64)->nullable();

            // Анкета преподавателя.
            $table->string('public_name', 150)->nullable();
            $table->string('headline', 150)->nullable();
            $table->text('bio')->nullable();
            $table->text('education')->nullable();
            $table->unsignedSmallInteger('experience_years')->nullable();
            $table->string('resume_url', 2048)->nullable();
            $table->unsignedInteger('desired_price')->nullable();
            $table->unsignedSmallInteger('lesson_duration')->nullable();

            // pending_review, approved, rejected, invited, registered
            $table->string('status', 30)->default('pending_review')->index();

            // Внутренние заметки для администратора и модераторов.
            $table->text('review_notes')->nullable();
            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('submitted_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tutor_candidates');
    }
};
