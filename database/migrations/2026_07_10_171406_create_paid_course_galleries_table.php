<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {

        Schema::create('paid_course_galleries', function (Blueprint $table) {

            $table->id();

            $table->foreignId('paid_course_id')
                ->constrained('paid_courses')
                ->cascadeOnDelete();

            $table->string('image');

            $table->timestamps();

        });

    }

    public function down(): void
    {

        Schema::dropIfExists('paid_course_galleries');

    }

};