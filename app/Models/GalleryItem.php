<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    protected $table = 'gallery';

    protected $fillable = ['image_url', 'caption', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];
}
