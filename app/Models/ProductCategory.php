<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ProductCategory extends Model
{
    protected $fillable = [
        'scope','title','slug','desc','sort_order','is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(ProductItem::class)->orderBy('sort_order');
    }

    protected static function booted(): void
    {
        static::saving(function (self $cat) {
            $cat->slug = $cat->slug ?: Str::slug($cat->title);
        });
    }
}
