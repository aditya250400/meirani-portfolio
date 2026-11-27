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
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name')->default('Meirani');
            $table->string('hero_title')->nullable();
            $table->string('tagline')->nullable();
            $table->string('about_title')->nullable();
            $table->text('about_description')->nullable();
            $table->string('wa_number')->nullable();
            $table->string('wa_default_text')->nullable();
            $table->boolean('is_open_for_freelance')->default(true);
            $table->string('availability_text')->nullable();
            $table->foreignId('active_track_id')->nullable()->constrained('tracks')->nullOnDelete();
            $table->string('theme_palette')->default('bloom-pink');
            $table->string('font_pair')->default('syne-dm');
            $table->string('default_meta_title')->nullable();
            $table->text('default_meta_description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
