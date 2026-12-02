<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MentoringGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'program_id', 'name', 'mentor_id', 'join_code', 'schedule_info',
    ];

    public function program(): BelongsTo
    {
        return $this->belongsTo(MentoringProgram::class, 'program_id');
    }

    public function mentor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mentor_id');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'group_members', 'group_id', 'mentee_id')
            ->withPivot('joined_at')
            ->withTimestamps();
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(GroupMember::class, 'group_id');
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(MentoringSession::class, 'group_id');
    }

    public function activeSession()
    {
        return $this->sessions()->where('status', 'open')->latest()->first();
    }

    public static function generateJoinCode(): string
    {
        do {
            $code = strtoupper(bin2hex(random_bytes(3)));
        } while (static::where('join_code', $code)->exists());

        return $code;
    }
}
