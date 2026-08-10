<?php

namespace App\Services;

use App\DTO\InterviewData;
use App\Models\Interview;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class InterviewService
{
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        return Interview::query()
            ->with([
                'jobApplication.candidate',
                'jobApplication.job.company',
                'creator',
            ])
            ->when(
                $filters['search'] ?? null,
                function ($query, $search) {
                    $query->where(function ($query) use ($search) {
                        $query->where(
                            'interviewer_name',
                            'like',
                            "%{$search}%"
                        )
                        ->orWhere(
                            'round',
                            'like',
                            "%{$search}%"
                        );
                    });
                }
            )
            ->when(
                $filters['result'] ?? null,
                fn ($query, $result) =>
                    $query->where('result', $result)
            )
            ->when(
                $filters['mode'] ?? null,
                fn ($query, $mode) =>
                    $query->where('mode', $mode)
            )
            ->when(
                $filters['date'] ?? null,
                fn ($query, $date) =>
                    $query->whereDate('scheduled_at', $date)
            )
            ->latest('scheduled_at')
            ->paginate(
                $filters['per_page'] ?? 15
            );
    }

    public function find(int $id): Interview
    {
        return Interview::with([
            'jobApplication.candidate',
            'jobApplication.job.company',
            'creator',
        ])->findOrFail($id);
    }

    public function create(InterviewData $data): Interview
    {
        return DB::transaction(function () use ($data) {

            $interview = Interview::create([
                'job_application_id' => $data->jobApplicationId,
                'created_by' => $data->createdBy,
                'round' => $data->round,
                'interviewer_name' => $data->interviewerName,
                'interviewer_email' => $data->interviewerEmail,
                'mode' => $data->mode,
                'scheduled_at' => $data->scheduledAt,
                'location' => $data->location,
                'feedback' => $data->feedback,
                'result' => $data->result,
            ]);

            return $interview->load([
                'jobApplication.candidate',
                'jobApplication.job.company',
                'creator',
            ]);
        });
    }

    public function update(
        Interview $interview,
        InterviewData $data
    ): Interview {
        return DB::transaction(function () use (
            $interview,
            $data
        ) {

            $interview->update([
                'job_application_id' => $data->jobApplicationId,
                'created_by' => $data->createdBy,
                'round' => $data->round,
                'interviewer_name' => $data->interviewerName,
                'interviewer_email' => $data->interviewerEmail,
                'mode' => $data->mode,
                'scheduled_at' => $data->scheduledAt,
                'location' => $data->location,
                'feedback' => $data->feedback,
                'result' => $data->result,
            ]);

            return $interview->load([
                'jobApplication.candidate',
                'jobApplication.job.company',
                'creator',
            ]);
        });
    }

    public function delete(Interview $interview): bool
    {
        return $interview->delete();
    }
}