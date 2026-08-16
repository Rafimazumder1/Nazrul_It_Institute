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
        Schema::create('certificates', function (Blueprint $table) {

    $table->id();

    // STUDENT INFO

    $table->string('student_id')->unique();

    $table->string('student_name');

    $table->string('course_name');

    // FILES

    $table->string('certificate_image')->nullable();

    $table->string('certificate_pdf')->nullable();

    // STATUS

    $table->boolean('status')->default(1);

    $table->timestamps();

});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};