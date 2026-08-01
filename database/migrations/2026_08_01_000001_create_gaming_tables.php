<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consoles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type')->default('ps5'); // ps5 | pc | vr | xbox | switch
            $table->string('branch')->default('main');
            $table->string('status')->default('active'); // active | maintenance | inactive
            $table->string('tv_details')->nullable();
            $table->unsignedTinyInteger('controller_count')->default(2);
            $table->string('image_url')->nullable();
            $table->json('games_installed')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('genre')->default('Action');
            $table->unsignedTinyInteger('max_players')->default(2);
            $table->text('description')->nullable();
            $table->string('cover_url')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('console_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('status')->default('booked'); // booked | available | reserved | maintenance
            $table->string('note')->nullable();          // internal, never shown publicly
            $table->unsignedTinyInteger('player_count')->nullable();
            $table->timestamps();
            $table->index(['console_id', 'date']);
        });

        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->date('preferred_date')->nullable();
            $table->string('preferred_time')->nullable();
            $table->text('message')->nullable();
            $table->string('status')->default('new'); // new | read | replied | rejected
            $table->timestamps();
        });

        Schema::create('pricing', function (Blueprint $table) {
            $table->id();
            $table->string('label');
            $table->decimal('price', 10, 2);
            $table->string('currency')->default('INR');
            $table->string('period')->default('hour');
            $table->unsignedTinyInteger('players_min')->default(1);
            $table->unsignedTinyInteger('players_max')->default(2);
            $table->text('description')->nullable();
            $table->string('badge')->nullable();
            $table->boolean('highlight')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
        });

        Schema::create('gallery', function (Blueprint $table) {
            $table->id();
            $table->string('image_url');
            $table->string('caption')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->string('reviewer_name');
            $table->string('avatar_url')->nullable();
            $table->unsignedTinyInteger('rating');
            $table->text('review_text');
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->text('answer');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->json('value');
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('gallery');
        Schema::dropIfExists('pricing');
        Schema::dropIfExists('enquiries');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('games');
        Schema::dropIfExists('consoles');
    }
};
