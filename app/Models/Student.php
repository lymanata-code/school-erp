<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Student extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid', 'company_id', 'student_code', 'first_name', 'last_name',
        'gender', 'dob', 'photo', 'blood_group', 'nationality', 'religion',
        'address', 'status',
    ];

    protected $casts = [
        'dob' => 'date',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $m): void {
            if (empty($m->uuid)) {
                $m->uuid = (string) Str::uuid();
            }
        });
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name.' '.($this->last_name ?? ''));
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function guardians(): BelongsToMany
    {
        return $this->belongsToMany(Guardian::class, 'guardian_student')
            ->withPivot('relationship', 'is_primary', 'can_pickup')
            ->withTimestamps();
    }
}
