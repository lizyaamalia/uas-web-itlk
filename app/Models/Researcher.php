<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Researcher extends Model
{
    protected $fillable = [
        'study_program_id',
        'name',
        'slug',
        'nidn',
        'position',
        'email',
        'expertise',
        'bio',
        'photo',
    ];

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function publications(): BelongsToMany
    {
        return $this->belongsToMany(Publication::class, 'publication_researcher')
            ->withPivot('author_order')
            ->orderByPivot('author_order');
    }

    public function getPhotoUrlAttribute(): ?string
    {
        $path = trim((string) $this->photo);

        if ($path === '') {
            return null;
        }

        if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        if (\Illuminate\Support\Str::startsWith($path, ['/', 'images/'])) {
            return asset($path);
        }

        return asset('storage/'.$path);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->whereLike('name', "%{$term}%")
                ->orWhereLike('expertise', "%{$term}%");
        });
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        if (! empty($filters['prodi'])) {
            $query->whereHas('studyProgram', function (Builder $p) use ($filters) {
                $p->where('slug', $filters['prodi']);
            });
        }

        return $query;
    }
}
