<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role', 20)->default('user')->index();
                $table->boolean('is_active')->default(true);
            });
        }

        Schema::create('user_bookmarks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('item_type', 30); // verse | mantra | temple | story | aarti | chalisa
            $table->string('item_id', 80);
            $table->string('title', 180);
            $table->string('subtitle', 220)->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'item_type', 'item_id']);
        });

        Schema::create('jap_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('mantra_title', 160);
            $table->unsignedInteger('count');
            $table->unsignedInteger('target')->default(108);
            $table->timestamps();
        });

        Schema::create('puja_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_ref', 24)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('temple_id')->nullable()->constrained()->nullOnDelete();
            $table->string('puja_name', 160);
            $table->string('time_slot', 40);
            $table->string('devotee_name', 120);
            $table->string('gotra', 80)->nullable();
            $table->unsignedInteger('amount_inr');
            $table->string('status', 30)->default('pending'); // pending | confirmed | completed
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('puja_bookings');
        Schema::dropIfExists('jap_sessions');
        Schema::dropIfExists('user_bookmarks');
    }
};
