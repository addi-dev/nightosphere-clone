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
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('show_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('source');

            // 0–100 stored as integer; treat as percentage
            $table->unsignedTinyInteger('score');

            $table->timestamps();

            $table->unique(['show_id', 'source']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};
