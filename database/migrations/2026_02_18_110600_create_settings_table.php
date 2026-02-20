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
        Schema::create('settings', function (Blueprint $query) {
    $query->id();
    // General & Logo
    $query->string('website_name')->nullable();
    $query->string('logo')->nullable();
    
    // Contact Info
    $query->string('email_1')->nullable();
    $query->string('email_2')->nullable();
    $query->string('mobile_1')->nullable();
    $query->string('mobile_2')->nullable();
    $query->text('address_1')->nullable();
    $query->text('address_2')->nullable();
    $query->text('map_url')->nullable();

    // About Us Section
    $query->string('about_title')->nullable();
    $query->string('about_image')->nullable();
    $query->text('who_we_are')->nullable();
    $query->text('what_we_do')->nullable();
    $query->text('why_choose_us')->nullable();
    $query->text('short_description')->nullable();
    $query->longText('description')->nullable();

    // Social Media
    $query->string('facebook_url')->nullable();
    $query->string('twitter_url')->nullable();
    $query->string('instagram_url')->nullable();
    $query->string('linkedin_url')->nullable();

    // SEO Settings
    $query->string('meta_title')->nullable();
    $query->text('meta_description')->nullable();
    $query->text('meta_keywords')->nullable();
    
    $query->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
