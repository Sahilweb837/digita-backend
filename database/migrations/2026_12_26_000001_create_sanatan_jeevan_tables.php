<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('deities', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('sanskrit_name')->nullable();
            $table->string('mantra')->nullable();
            $table->text('description')->nullable();
            $table->string('image_url')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('temples', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('city');
            $table->string('state');
            $table->string('deity');
            $table->string('category')->default('General');
            $table->string('darshan_timings')->nullable();
            $table->string('aarti_timings')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->decimal('rating', 2, 1)->default(4.8);
            $table->string('architecture')->nullable();
            $table->text('history')->nullable();
            $table->json('highlights')->nullable();
            $table->string('image_url')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('scriptures', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('language')->default('Sanskrit');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('scripture_chapters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scripture_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('chapter_number');
            $table->string('title_en');
            $table->string('title_hi')->nullable();
            $table->string('title_sa')->nullable();
            $table->unsignedInteger('verse_count')->default(0);
            $table->text('summary')->nullable();
            $table->timestamps();
        });

        Schema::create('scripture_verses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chapter_id')->constrained('scripture_chapters')->cascadeOnDelete();
            $table->unsignedInteger('verse_number');
            $table->text('sanskrit');
            $table->text('transliteration')->nullable();
            $table->text('hindi')->nullable();
            $table->text('english')->nullable();
            $table->text('explanation')->nullable();
            $table->timestamps();
        });

        Schema::create('mantras', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('deity');
            $table->string('category')->default('Peace');
            $table->text('sanskrit');
            $table->text('transliteration')->nullable();
            $table->text('meaning')->nullable();
            $table->text('benefit')->nullable();
            $table->string('audio_url')->nullable();
            $table->string('duration')->nullable();
            $table->unsignedInteger('recommended_count')->default(108);
            $table->string('image_url')->nullable();
            $table->timestamps();
        });

        Schema::create('festivals', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('festival_date');
            $table->string('tithi')->nullable();
            $table->text('description')->nullable();
            $table->text('significance')->nullable();
            $table->string('image_url')->nullable();
            $table->timestamps();
        });

        Schema::create('puja_guides', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('deity');
            $table->string('duration')->nullable();
            $table->string('best_time')->nullable();
            $table->json('samagri')->nullable();
            $table->json('steps')->nullable();
            $table->timestamps();
        });

        Schema::create('stories', function (Blueprint $table) {
            $table->id();
            $table->string('collection');
            $table->string('title');
            $table->string('read_time')->nullable();
            $table->text('moral')->nullable();
            $table->text('summary')->nullable();
            $table->json('content')->nullable();
            $table->string('image_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stories');
        Schema::dropIfExists('puja_guides');
        Schema::dropIfExists('festivals');
        Schema::dropIfExists('mantras');
        Schema::dropIfExists('scripture_verses');
        Schema::dropIfExists('scripture_chapters');
        Schema::dropIfExists('scriptures');
        Schema::dropIfExists('temples');
        Schema::dropIfExists('deities');
    }
};
