<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paid_course_types', function (Blueprint $table) {

            $table->id();

            $table->foreignId('category_id')
                ->constrained('paid_course_categories')
                ->cascadeOnDelete();

            $table->string('name');

            $table->string('slug');
            
            $table->text('description')->nullable();

            $table->integer('serial')->default(1);

            $table->boolean('status')->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paid_course_types');
    }
};