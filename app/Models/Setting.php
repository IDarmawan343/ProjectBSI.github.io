<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'settings';

    protected $fillable = [
        'bank_name',
        'tagline',
        'address',
        'phone',
        'email',
        'logo',
        'copyright',

        // Hero Text
        'hero_badge',
        'hero_title',
        'hero_subtitle',
        'hero_cta_text',
        'hero_cta_link',

        // (kolom lama) opsional
        'hero_images',

        // Advantages
        'advantages_title',
        'advantages_message',
        'advantages_items',

        // ✅ Map
        'map_embed_src',

        // (kalau kamu sudah pakai profil di settings)
        'profile_title',
        'profile_badge',
        'profile_image',
        'profile_desc_short',
        'profile_desc_full',
    ];

    protected $casts = [
        'hero_images' => 'array',
        'advantages_items' => 'array',
    ];

    /**
     * ✅ Singleton setting (selalu pakai ID=1)
     */
    public static function singleton(): self
    {
        return static::firstOrCreate(
            ['id' => 1],
            ['bank_name' => 'Bank Syariah Indonesia'] // default biar tidak error NOT NULL
        );
    }

    public function heroImages()
    {
        return $this->hasMany(\App\Models\HeroImage::class)->orderBy('sort_order');
    }
}
