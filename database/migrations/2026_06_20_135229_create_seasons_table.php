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
        Schema::create('seasons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('show_id')
                ->constrained()
                ->cascadeOnDelete();
            // 1, 2, 3 … for regular seasons; 0 for specials/films
            $table->unsignedTinyInteger('season_number');

            $table->enum('type', ['regular', 'special', 'film'])->default('regular');

            // Per-season card colours matching the original site
            $table->char('accent_color', 7)->default('#6fab29');
            $table->char('text_color', 7)->default('#ffffff');
            
            $table->timestamps();
            
            $table->unique(['show_id', 'season_number', 'type'], 'uq_show_season_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seasons');
    }
};
