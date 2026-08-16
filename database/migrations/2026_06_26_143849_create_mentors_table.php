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
        Schema::create('mentors', function (Blueprint $table) {

    $table->id();

    // ADMIN CUSTOM ID
    $table->string('mentor_id')->unique();

    $table->string('name');

    $table->string('designation');

    $table->string('category');

    $table->string('department');

    $table->string('phone')->nullable();

    $table->string('email')->nullable();

    $table->text('details')->nullable();

    $table->string('image')->nullable();

    $table->boolean('status')->default(1);

    $table->timestamps();

});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mentors');
    }
};