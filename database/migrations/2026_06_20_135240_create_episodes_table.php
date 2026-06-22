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
        Schema::create('episodes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('season_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->unsignedSmallInteger('episode_number');

            // Arabic label: 'الحلقة 01', 'المهمة الدرامية' (for specials)
            $table->string('title_ar', 200)->nullable();

            $table->string('thumbnail_url', 500)->nullable();

            $table->timestamps();

            $table->unique(['season_id', 'episode_number'], 'uq_season_episode');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('episodes');
    }
};
