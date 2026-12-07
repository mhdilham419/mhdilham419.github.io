<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tour_packages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('location');
            $table->string('duration');
            $table->string('category'); // private-trip, open-trip, group-tour
            $table->unsignedInteger('price');
            $table->string('unit')->default('/pax');
            $table->string('badge')->nullable();
            $table->string('image_url')->nullable();
            $table->text('summary');
            $table->json('highlights')->nullable();
            $table->json('includes')->nullable();
            $table->json('excludes')->nullable();
            $table->json('itinerary')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('rental_cars', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type'); // city-car, mpv, premium-mpv, minibus
            $table->string('transmission');
            $table->string('seats');
            $table->unsignedInteger('price_with_driver');
            $table->unsignedInteger('price_self_drive')->nullable();
            $table->string('image_url')->nullable();
            $table->json('features')->nullable();
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });

        Schema::create('glampings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('location');
            $table->string('capacity');
            $table->unsignedInteger('price_per_night');
            $table->string('image_url')->nullable();
            $table->json('perks')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('category');
            $table->string('image_url')->nullable();
            $table->text('excerpt');
            $table->longText('content');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('booking_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();
            $table->string('service_type'); // tour, rental, glamping
            $table->string('service_name');
            $table->string('customer_name');
            $table->string('customer_whatsapp');
            $table->date('travel_date');
            $table->unsignedInteger('participants')->default(1);
            $table->text('notes')->nullable();
            $table->string('status')->default('pending'); // pending, confirmed, completed, cancelled
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_inquiries');
        Schema::dropIfExists('blog_posts');
        Schema::dropIfExists('glampings');
        Schema::dropIfExists('rental_cars');
        Schema::dropIfExists('tour_packages');
    }
};
