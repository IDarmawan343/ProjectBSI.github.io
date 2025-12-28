<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroImage extends Model
{
    protected $fillable = [
        'setting_id',
        'path',
        'label',
        'sort_order',
    ];

    public function setting()
    {
        return $this->belongsTo(Setting::class);
    }
}
