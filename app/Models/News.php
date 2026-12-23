<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class News extends Model
{
    protected $fillable = ['title', 'slug', 'category', 'body', 'image', 'published_at'];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    public function getExcerptAttribute(): string
    {
        return (string) Str::of($this->body)->split('/\n\n/')->first();
    }

    public function getImageUrlAttribute(): ?string
    {
        return self::resolveImageUrl($this->image);
    }

    public static function resolveImageUrl(?string $path): ?string
    {
        $path = trim((string) $path);

        if ($path === '') {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        if (Str::startsWith($path, ['/', 'images/'])) {
            return asset($path);
        }

        return asset('storage/'.$path);
    }
}
