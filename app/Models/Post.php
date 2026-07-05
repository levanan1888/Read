<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'summary',
        'content',
        'image',
        'date',
        'read_time',
        'featured',
        'author',
        'post_type',
        'source_url',
    ];

    // Post type constants
    const TYPE_PERSONAL  = 'personal';
    const TYPE_CRAWLED   = 'crawled';
    const TYPE_SCRAPBOOK = 'scrapbook';

    // Scopes
    public function scopePersonal($query)    { return $query->where('post_type', self::TYPE_PERSONAL); }
    public function scopeCrawled($query)     { return $query->where('post_type', self::TYPE_CRAWLED); }
    public function scopeScrapbook($query)   { return $query->where('post_type', self::TYPE_SCRAPBOOK); }
    public function scopePublicBlog($query)  { return $query->whereIn('post_type', [self::TYPE_PERSONAL, self::TYPE_CRAWLED]); }


    protected $casts = [
        'featured' => 'boolean',
        'date' => 'date',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
