<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudyProgram extends Model
{
    protected $fillable = ['name', 'slug', 'degree', 'description', 'accreditation'];

    public function researchers(): HasMany
    {
        return $this->hasMany(Researcher::class);
    }
}
