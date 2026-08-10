<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Interview extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'job_application_id',
        'created_by',
        'round',
        'interviewer_name',
        'interviewer_email',
        'mode',
        'scheduled_at',
        'location',
        'feedback',
        'result',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
        ];
    }

    public function jobApplication(): BelongsTo
    {
        return $this->belongsTo(JobApplication::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }
}