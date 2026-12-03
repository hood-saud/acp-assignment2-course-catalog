<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instructor_id')->constrained()->restrictOnDelete();
            $table->string('code', 20)->unique();
            $table->string('title');
            $table->string('category');
            $table->string('summary');
            $table->text('description');
            $table->unsignedTinyInteger('credits');
            $table->string('level', 30);
            $table->json('learning_outcomes');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
