<?php

namespace App\Services;

use App\DTO\JobData;
use App\Models\Job;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class JobService
{
    public function getAll(array $filters): LengthAwarePaginator
    {
        return Job::query()
            ->when(
                $filters['search'] ?? null,
                fn ($query, $search) => $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('job_code', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%");
                })
            )
            ->latest()
            ->paginate(
                $filters['per_page'] ?? 10
            );
    }

    public function create(JobData $data): Job
    {
        return Job::create([
            'company_id' => $data->companyId,
            'created_by' => $data->createdBy,
            'title' => $data->title,
            'job_code' => $data->jobCode,
            'description' => $data->description,
            'experience_min' => $data->experienceMin,
            'experience_max' => $data->experienceMax,
            'salary_min' => $data->salaryMin,
            'salary_max' => $data->salaryMax,
            'employment_type' => $data->employmentType,
            'work_mode' => $data->workMode,
            'openings' => $data->openings,
            'location' => $data->location,
            'expiry_date' => $data->expiryDate,
            'status' => $data->status,
        ]);
    }

    public function update(
        Job $job,
        JobData $data
    ): Job {

        $job->update([
            'company_id' => $data->companyId,
            'title' => $data->title,
            'job_code' => $data->jobCode,
            'description' => $data->description,
            'experience_min' => $data->experienceMin,
            'experience_max' => $data->experienceMax,
            'salary_min' => $data->salaryMin,
            'salary_max' => $data->salaryMax,
            'employment_type' => $data->employmentType,
            'work_mode' => $data->workMode,
            'openings' => $data->openings,
            'location' => $data->location,
            'expiry_date' => $data->expiryDate,
            'status' => $data->status,
        ]);

        return $job->fresh();
    }

    public function delete(Job $job): void
    {
        $job->delete();
    }
}