<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // ФИО для всех пользователей, в том числе для сертификатов.
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('middle_name', 100)->nullable();

            // Данные для входа.
            $table->string('login', 30)->unique();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');

            // Данные ученика.
            $table->date('birth_date')->nullable();
            $table->string('school_class')->nullable();

            // Местоположение и часовой пояс.
            $table->string('city', 150)->nullable();
            $table->string('region', 150)->nullable();
            $table->string('timezone', 64)->nullable();

            $table->string('avatar_path')->nullable();
            $table->boolean('email_notifications')->default(true);
            // Допустимые роли: student, tutor, moderator, admin.
            $table->string('role', 20)->default('srudent')->index();

            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};