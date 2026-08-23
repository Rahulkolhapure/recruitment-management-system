<?php

namespace App\DTO;
use Illuminate\Http\UploadedFile;

class CompanyData
{
    public function __construct(
        public readonly ?int $userId,
        public readonly string $companyName,
        public readonly string|UploadedFile|null $companyLogo,
        public readonly ?string $website,
        public readonly ?string $industry,
        public readonly ?string $companySize,
        public readonly ?int $foundedYear,
        public readonly ?string $description,
        public readonly ?string $email,
        public readonly ?string $phone,
        public readonly ?string $country,
        public readonly ?string $state,
        public readonly ?string $city,
        public readonly ?string $address,
        public readonly ?string $pincode,
        public readonly bool $status,
    ) {}

    public static function fromArray(array $data, ?int $userId = null): self
    {
        return new self(
            userId: $userId,
            companyName: $data['company_name'],
            companyLogo: $data['company_logo'] ?? null,
            website: $data['website'] ?? null,
            industry: $data['industry'] ?? null,
            companySize: $data['company_size'] ?? null,
            foundedYear: $data['founded_year'] ?? null,
            description: $data['description'] ?? null,
            email: $data['email'] ?? null,
            phone: $data['phone'] ?? null,
            country: $data['country'] ?? null,
            state: $data['state'] ?? null,
            city: $data['city'] ?? null,
            address: $data['address'] ?? null,
            pincode: $data['pincode'] ?? null,
            status: $data['status'],
        );
    }
}