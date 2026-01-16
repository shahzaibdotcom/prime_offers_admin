<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('home_sections', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('type', ['carousel', 'grid', 'list', 'banner'])->default('carousel');
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('home_tiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('home_section_id')->constrained()->onDelete('cascade');
            $table->string('title')->nullable();
            $table->string('image_url')->nullable();
            $table->string('action_type')->nullable(); // e.g., 'offer', 'category', 'url'
            $table->string('action_value')->nullable(); // e.g., '12' (ID) or 'https://...'
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_tiles');
        Schema::dropIfExists('home_sections');
    }
};
