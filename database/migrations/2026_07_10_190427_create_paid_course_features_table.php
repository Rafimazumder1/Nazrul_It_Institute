<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {

        Schema::create('paid_course_features', function (Blueprint $table) {

            $table->id();

            $table->foreignId('paid_course_id')
                ->constrained('paid_courses')
                ->cascadeOnDelete();

            /*
            feature
            prerequisite
            */

            $table->enum('type', [

                'feature',

                'prerequisite'

            ]);

            /*
            fa-solid fa-video

            fa-solid fa-book

            */

            $table->string('icon');

            $table->string('title');

            $table->integer('serial')->default(1);

            $table->timestamps();

        });

    }

    public function down(): void
    {

        Schema::dropIfExists('paid_course_features');

    }

};