<?php

namespace App\DTO;

class JobData
{
    public function __construct(
        public readonly int $companyId,
        public readonly ?int $createdBy,
        public readonly string $title,
        public readonly ?string $jobCode,
        public readonly string $description,
        public readonly ?float $experienceMin,
        public readonly ?float $experienceMax,
        public readonly ?float $salaryMin,
        public readonly ?float $salaryMax,
        public readonly string $employmentType,
        public readonly string $workMode,
        public readonly int $openings,
        public readonly ?string $location,
        public readonly ?string $expiryDate,
        public readonly string $status,
    ) {}

    public static function fromArray(
        array $data,
        ?int $createdBy = null
    ): self {
        return new self(
            companyId: $data['company_id'],
            createdBy: $createdBy,
            title: $data['title'],
            jobCode: $data['job_code'] ?? null,
            description: $data['description'],
            experienceMin: $data['experience_min'] ?? null,
            experienceMax: $data['experience_max'] ?? null,
            salaryMin: $data['salary_min'] ?? null,
            salaryMax: $data['salary_max'] ?? null,
            employmentType: $data['employment_type'],
            workMode: $data['work_mode'],
            openings: $data['openings'],
            location: $data['location'] ?? null,
            expiryDate: $data['expiry_date'] ?? null,
            status: $data['status'],
        );
    }
}