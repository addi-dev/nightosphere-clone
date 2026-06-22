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
        Schema::create('shows', function (Blueprint $table) {
            $table->id();
            $table->string('title_ar');
            $table->string('title_original');
            $table->string('title_dubbed');
            $table->string('slug');
            $table->string('cover_image');
            $table->string('background_image');
            $table->string('logo_image');
            $table->string('color');
            $table->year('year_start');
            $table->year('year_end')->default(0); // 0 => still ongoing
            $table->foreignId('studio_id')->constrained('studios', 'id');
            $table->string('source_platform')->nullable();
            $table->text('synopsis'); // Summary
            $table->boolean('is_downloadable')->default(false); // ?can this be downloaded?
            $table->boolean('is_published')->default(false); //? Save as draft
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shows');
    }
};
