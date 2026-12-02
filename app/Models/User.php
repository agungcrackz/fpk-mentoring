<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'npm', 'name', 'email', 'password', 'role', 'status', 'prodi', 'phone', 'photo',
        'reviewed_at', 'reviewed_by', 'reject_reason',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'reviewed_at' => 'datetime',
        ];
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isMentor(): bool
    {
        return $this->role === 'mentor';
    }

    public function isMentee(): bool
    {
        return $this->role === 'mentee';
    }

    public function mentoredGroups(): HasMany
    {
        return $this->hasMany(MentoringGroup::class, 'mentor_id');
    }

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(MentoringGroup::class, 'group_members', 'mentee_id', 'group_id')
            ->withPivot('joined_at')
            ->withTimestamps();
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(GroupMember::class, 'mentee_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'mentee_id');
    }

    public function dashboardRoute(): string
    {
        return match ($this->role) {
            'admin' => route('admin.dashboard'),
            'mentor' => route('mentor.dashboard'),
            default => route('mentee.dashboard'),
        };
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name));

        return strtoupper(substr($parts[0] ?? '', 0, 1).substr(end($parts) ?: '', 0, 1));
    }

    public function photoUrl(): ?string
    {
        return $this->photo ? asset('storage/'.$this->photo) : null;
    }

    public function avatarUrl(): string
    {
        return $this->photoUrl() ?? asset('images/user-default.png');
    }

    public static function generateEmailFromNpm(string $npm): string
    {
        $base = \Illuminate\Support\Str::slug($npm);
        $email = "{$base}@mentee.fpk.id";
        $i = 1;

        while (static::where('email', $email)->exists()) {
            $email = "{$base}{$i}@mentee.fpk.id";
            $i++;
        }

        return $email;
    }
}
