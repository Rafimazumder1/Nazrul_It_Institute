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
        Schema::create('paid_courses', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Category & Type
            |--------------------------------------------------------------------------
            */

            $table->foreignId('category_id')
                ->constrained('paid_course_categories')
                ->cascadeOnDelete();

            $table->foreignId('type_id')
                ->constrained('paid_course_types')
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Mentor
            |--------------------------------------------------------------------------
            */

            $table->foreignId('mentor_id')
                ->constrained('mentors')
                ->cascadeOnDelete();

                $table->enum('course_mode', ['online','offline'])->default('online');

            /*
            |--------------------------------------------------------------------------
            | Basic Information
            |--------------------------------------------------------------------------
            */

            $table->string('course_heading');

            $table->string('slug')->unique();

            $table->string('course_slogan')->nullable();
            

            /*
            |--------------------------------------------------------------------------
            | Images & PDF
            |--------------------------------------------------------------------------
            */

            $table->string('banner')->nullable();

            $table->string('thumbnail')->nullable();

            $table->string('course_pdf')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Fee
            |--------------------------------------------------------------------------
            */

            $table->decimal('course_fee', 10, 2)->default(0);

            $table->decimal('discount_amount', 10, 2)->default(0);

            $table->decimal('discount_percentage', 5, 2)->default(0);

            $table->decimal('final_fee', 10, 2)->default(0);

            /*
            |--------------------------------------------------------------------------
            | Course Information
            |--------------------------------------------------------------------------
            */

            $table->string('duration')->nullable();

            $table->integer('student_seat')->default(0);

            $table->string('language')->default('Bangla');

            $table->string('course_level')->nullable();

            /*
            |--------------------------------------------------------------------------
            | CKEditor Fields
            |--------------------------------------------------------------------------
            */

            $table->longText('course_info')->nullable();

            $table->longText('prerequisite')->nullable();

            $table->longText('material_included')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Video
            |--------------------------------------------------------------------------
            */

            $table->string('promo_video')->nullable();

            /*
            |--------------------------------------------------------------------------
            | SEO
            |--------------------------------------------------------------------------
            */

            $table->string('meta_title')->nullable();

            $table->text('meta_description')->nullable();

            $table->text('meta_keywords')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Status
            |--------------------------------------------------------------------------
            */

            $table->boolean('status')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */

    public function down(): void
    {
        Schema::dropIfExists('paid_courses');
    }
};