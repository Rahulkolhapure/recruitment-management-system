<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Candidate extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'created_by',
        'first_name',
        'last_name',
        'email',
        'phone',
        'total_experience',
        'current_company',
        'current_designation',
        'current_ctc',
        'expected_ctc',
        'notice_period',
        'current_location',
        'preferred_location',
        'resume',
        'summary',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'total_experience' => 'decimal:1',
            'current_ctc' => 'decimal:2',
            'expected_ctc' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function jobApplications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }
}