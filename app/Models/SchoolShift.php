<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SchoolShift extends Model
{
    use SoftDeletes;

    protected $table = 'school_shifts';

    protected $fillable = ['branch_id', 'name', 'start_time', 'end_time', 'status'];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
