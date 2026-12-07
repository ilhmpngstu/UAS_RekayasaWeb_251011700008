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
        Schema::create('company_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('tagline');
            $table->string('founded_year')->nullable();
            $table->string('founder_name');
            $table->string('founder_title');
            $table->string('hero_title');
            $table->text('hero_subtitle');
            $table->text('about_description');
            $table->text('vision');
            $table->text('mission');
            $table->string('email');
            $table->string('phone');
            $table->text('address');
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_profiles');
    }
};
