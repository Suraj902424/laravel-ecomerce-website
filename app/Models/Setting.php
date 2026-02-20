<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'website_name', 'logo', 'about_image', 'email_1', 'email_2', 'mobile_1', 'mobile_2', 
        'address_1', 'address_2', 'map_url', 'about_title', 'who_we_are', 
        'what_we_do', 'why_choose_us', 'short_description', 'description',
        'facebook_url', 'instagram_url', 'twitter_url', 'linkedin_url',
        'meta_title', 'meta_description', 'meta_keywords'
    ];

    /**
     * Logo URL Accessor
     * Blade me use karein: {{ $globalSetting->logo_url }}
     */
    public function getLogoUrlAttribute()
    {
        if ($this->logo && file_exists(public_path('uploads/settings/' . $this->logo))) {
            return asset('uploads/settings/' . $this->logo);
        }
        // Agar logo nahi hai toh ye default image dikhayega
        return asset('front-assets/img/logo.png'); 
    }

    /**
     * About Image URL Accessor
     * Blade me use karein: {{ $globalSetting->about_image_url }}
     */
    public function getAboutImageUrlAttribute()
    {
        if ($this->about_image && file_exists(public_path('uploads/settings/' . $this->about_image))) {
            return asset('uploads/settings/' . $this->about_image);
        }
        // Default about image
        return asset('front-assets/img/about/about-us.jpg');
    }
}