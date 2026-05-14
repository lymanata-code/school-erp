<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Staff extends Model
{
    use SoftDeletes;

    protected $table = 'staff';

    protected $fillable = [
        'uuid', 'company_id', 'branch_id', 'user_id', 'department_id', 'designation_id',
        'staff_code', 'name', 'gender', 'dob', 'phone', 'email', 'address',
        'joining_date', 'basic_salary', 'employment_type', 'status',
    ];

    protected $casts = [
        'dob' => 'date',
        'joining_date' => 'date',
        'basic_salary' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $m): void {
            if (empty($m->uuid)) {
                $m->uuid = (string) Str::uuid();
            }
        });
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function designation(): BelongsTo
    {
        return $this->belongsTo(Designation::class);
    }
}
