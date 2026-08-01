<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Job extends Model
{
    use SoftDeletes;

    protected $table = 'job_posts';

    protected $fillable = [
        'company_id',
        'created_by',
        'title',
        'job_code',
        'description',
        'experience_min',
        'experience_max',
        'salary_min',
        'salary_max',
        'employment_type',
        'work_mode',
        'openings',
        'location',
        'expiry_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'experience_min' => 'decimal:1',
            'experience_max' => 'decimal:1',
            'salary_min' => 'decimal:2',
            'salary_max' => 'decimal:2',
            'expiry_date' => 'date',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function creator(): BelongsTo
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