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
        Schema::create('tutors', function (Blueprint $table) {
            $table->id();

            // Одна анкета репетитора на один аккаунт.
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();

            // Информация анкеты.
            // Официальное ФИО хранится в users и здесь не дублируется.
            $table->string('public_name', 150)->nullable();
            $table->string('headline', 150)->nullable();
            $table->text('bio')->nullable();

            $table->text('education')->nullable();
            $table->unsignedSmallInteger('experience_years')->nullable();
            $table->string('resume_url', 2048)->nullable();

            // Состояние анкеты для будущей проверки модератором.
            $table->string('verification_status', 30)->default('draft')->index();

            // Настройки занятий.
            $table->unsignedInteger('price')->nullable();
            $table->unsignedSmallInteger('lesson_duration')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tutors');
    }
};
