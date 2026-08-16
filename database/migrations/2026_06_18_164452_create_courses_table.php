<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('courses', function (Blueprint $table) {

        $table->id();

        $table->foreignId('course_category_id');

        $table->string('title');

        $table->string('image')->nullable();

        $table->longText('description')->nullable();

        $table->string('duration')->nullable();

        $table->string('trainer')->nullable();

        $table->string('pdf')->nullable();

        $table->tinyInteger('status')->default(1);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};