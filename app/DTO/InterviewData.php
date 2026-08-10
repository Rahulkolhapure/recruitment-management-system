<?php

namespace App\DTO;

class InterviewData
{
    public function __construct(
        public readonly int $jobApplicationId,
        public readonly ?int $createdBy,
        public readonly string $round,
        public readonly string $interviewerName,
        public readonly ?string $interviewerEmail,
        public readonly string $mode,
        public readonly string $scheduledAt,
        public readonly ?string $location,
        public readonly ?string $feedback,
        public readonly string $result,
    ) {}

    public static function fromArray(
        array $data,
        ?int $createdBy = null
    ): self {
        return new self(
            jobApplicationId: $data['job_application_id'],
            createdBy: $createdBy,
            round: $data['round'],
            interviewerName: $data['interviewer_name'],
            interviewerEmail: $data['interviewer_email'] ?? null,
            mode: $data['mode'],
            scheduledAt: $data['scheduled_at'],
            location: $data['location'] ?? null,
            feedback: $data['feedback'] ?? null,
            result: $data['result'],
        );
    }
}