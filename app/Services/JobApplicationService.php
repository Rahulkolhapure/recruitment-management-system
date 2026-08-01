<?php

namespace App\Services;

use App\DTO\JobApplicationData;
use App\Models\JobApplication;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class JobApplicationService
{
    public function getAll(array $filters): LengthAwarePaginator
    {
        return JobApplication::with([
                'candidate',
                'job.company',
                'creator',
            ])
            ->when(
                $filters['search'] ?? null,
                function ($query, $search) {
                    $query->whereHas('candidate', function ($q) use ($search) {
                        $q->where('first_name', 'like', "%{$search}%")
                          ->orWhere('last_name', 'like', "%{$search}%");
                    })->orWhereHas('job', function ($q) use ($search) {
                        $q->where('title', 'like', "%{$search}%");
                    });
                }
            )
            ->latest()
            ->paginate($filters['per_page'] ?? 10);
    }

    public function create(JobApplicationData $data): JobApplication
    {
        return JobApplication::create([
            'candidate_id' => $data->candidateId,
            'job_id' => $data->jobId,
            'created_by' => $data->createdBy,
            'applied_at' => $data->appliedAt,
            'status' => $data->status,
            'source' => $data->source,
            'notes' => $data->notes,
        ]);
    }

    public function update(
        JobApplication $jobApplication,
        JobApplicationData $data
    ): JobApplication {

        $jobApplication->update([
            'candidate_id' => $data->candidateId,
            'job_id' => $data->jobId,
            'applied_at' => $data->appliedAt,
            'status' => $data->status,
            'source' => $data->source,
            'notes' => $data->notes,
        ]);

        return $jobApplication->fresh([
            'candidate',
            'job.company',
            'creator',
        ]);
    }

    public function delete(JobApplication $jobApplication): void
    {
        $jobApplication->delete();
    }
}