<?php

namespace App\DTO;
use Illuminate\Http\UploadedFile;

class CandidateData
{
    public function __construct(
        public readonly ?int $createdBy,
        public readonly string $firstName,
        public readonly string $lastName,
        public readonly string $email,
        public readonly ?string $phone,
        public readonly float $totalExperience,
        public readonly ?string $currentCompany,
        public readonly ?string $currentDesignation,
        public readonly ?float $currentCtc,
        public readonly ?float $expectedCtc,
        public readonly ?int $noticePeriod,
        public readonly ?string $currentLocation,
        public readonly ?string $preferredLocation,
        public readonly ?UploadedFile $resume,
        public readonly ?string $summary,
        public readonly string $status,
    ) {}

    public static function fromArray(
        array $data,
        ?int $createdBy = null
    ): self {
        return new self(
            createdBy: $createdBy,
            firstName: $data['first_name'],
            lastName: $data['last_name'],
            email: $data['email'],
            phone: $data['phone'] ?? null,
            totalExperience: (float) ($data['total_experience'] ?? 0),
            currentCompany: $data['current_company'] ?? null,
            currentDesignation: $data['current_designation'] ?? null,
            currentCtc: isset($data['current_ctc'])
                ? (float) $data['current_ctc']
                : null,
            expectedCtc: isset($data['expected_ctc'])
                ? (float) $data['expected_ctc']
                : null,
            noticePeriod: $data['notice_period'] ?? null,
            currentLocation: $data['current_location'] ?? null,
            preferredLocation: $data['preferred_location'] ?? null,
            resume: $data['resume'] ?? null,
            summary: $data['summary'] ?? null,
            status: $data['status'] ?? 'New',
        );
    }
}