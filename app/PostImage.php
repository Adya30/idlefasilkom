<?php

namespace App;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class PostImage extends Model
{
    use HasUuids;

    protected $table = 'post_images';
    protected $fillable = ['url', 'thumb', 'tag', 'name'];
}
