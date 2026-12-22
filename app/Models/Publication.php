<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Publication extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'abstract',
        'year',
        'type',
        'venue',
        'doi',
        'file_url',
        'is_published',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function researchers(): BelongsToMany
    {
        return $this->belongsToMany(Researcher::class, 'publication_researcher')
            ->withPivot('author_order')
            ->orderByPivot('author_order');
    }

    public static function typeLabels(): array
    {
        return [
            'jurnal' => 'Jurnal Ilmiah',
            'prosiding' => 'Prosiding',
            'buku' => 'Buku Ajar',
            'tesis' => 'Tesis Magister',
        ];
    }

    public static function typeLabel(?string $type): string
    {
        return self::typeLabels()[$type] ?? ucfirst((string) $type);
    }

    public static function typeVariant(?string $type): string
    {
        return match ($type) {
            'prosiding' => 'success',
            'buku' => 'warning',
            'tesis' => 'neutral',
            default => 'primary',
        };
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->whereLike('title', "%{$term}%")
                ->orWhereLike('abstract', "%{$term}%")
                ->orWhereLike('doi', "%{$term}%")
                ->orWhereHas('researchers', function (Builder $r) use ($term) {
                    $r->whereLike('name', "%{$term}%");
                });
        });
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        if (! empty($filters['year'])) {
            $query->where('year', (int) $filters['year']);
        }

        if (! empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (! empty($filters['prodi'])) {
            $query->whereHas('researchers.studyProgram', function (Builder $p) use ($filters) {
                $p->where('slug', $filters['prodi']);
            });
        }

        return $query;
    }
}
