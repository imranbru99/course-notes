<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_notes', function (Blueprint $table) {
            $table->id();
            $table->string('course');
            $table->unsignedInteger('lesson_no')->default(0);
            $table->text('note')->nullable();
            $table->string('assignment');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_notes');
    }
};
