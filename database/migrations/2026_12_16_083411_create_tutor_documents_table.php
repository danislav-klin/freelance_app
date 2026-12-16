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
        Schema::create('tutor_documents', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tutor_id')
                ->constrained('tutors')
                ->cascadeOnDelete();

            // Путь к файлу в закрытом хранилище Laravel.
            $table->string('path', 1024);

            $table->string('original_name', 255);
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('size')->nullable();

            // Например: diploma, certificate, resume.
            $table->string('document_type', 40)->nullable();

            $table->timestamps();

            $table->index(['tutor_id', 'document_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tutor_documents');
    }
};
