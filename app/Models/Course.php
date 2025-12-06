<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'thumbnail',
        'content_file'
    ];

    protected $appends = ['thumbnail_url', 'content_file_url'];

    public function getThumbnailUrlAttribute()
    {
        return $this->thumbnail ? asset('storage/' . $this->thumbnail) : null;
    }

    public function getContentFileUrlAttribute()
    {
        return $this->content_file ? asset('storage/' . $this->content_file) : null;
    }
}
