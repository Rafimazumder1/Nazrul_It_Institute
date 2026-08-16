<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('paid_courses', function (Blueprint $table) {

            $table->longText('why_learn')->nullable();

            $table->longText('career_opportunity')->nullable();

            $table->longText('faq')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('paid_courses', function (Blueprint $table) {

            $table->dropColumn([
                'why_learn',
                'career_opportunity',
                'faq'
            ]);

        });
    }
};