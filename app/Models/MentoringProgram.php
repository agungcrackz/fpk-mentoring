<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MentoringProgram extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'name', 'description', 'color_badge', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function groups(): HasMany
    {
        return $this->hasMany(MentoringGroup::class, 'program_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
