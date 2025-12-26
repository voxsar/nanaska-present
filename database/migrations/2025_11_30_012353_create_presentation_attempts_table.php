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
        Schema::create('presentation_attempts', function (Blueprint $table) {
            $table->id();
            $table->string('video_path')->nullable();
            $table->string('audio_path')->nullable();
			//transscript of the presentation attempt
			$table->text('transcript')->nullable();
			$table->text('visual_analysis')->nullable();
			$table->foreignId('presentation_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presentation_attempts');
    }
};
