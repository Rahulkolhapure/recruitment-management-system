<?php

namespace App\DTO;

class JobApplicationData
{
    public function __construct(
        public readonly int $candidateId,
        public readonly int $jobId,
        public readonly ?int $createdBy,
        public readonly string $appliedAt,
        public readonly string $status,
        public readonly ?string $source,
        public readonly ?string $notes,
    ) {}

    public static function fromArray(
        array $data,
        ?int $createdBy = null
    ): self {
        return new self(
            candidateId: $data['candidate_id'],
            jobId: $data['job_id'],
            createdBy: $createdBy,
            appliedAt: $data['applied_at'],
            status: $data['status'],
            source: $data['source'] ?? null,
            notes: $data['notes'] ?? null,
        );
    }
}