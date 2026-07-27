<?php

namespace App\Services;

use App\DTO\CompanyData;
use App\Models\Company;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
class CompanyService
{
    public function create(CompanyData $data): Company
    {
        return Company::create([
            'user_id' => $data->userId ?? auth()->id(),
            'company_name' => $data->companyName,
            'company_logo' => $data->companyLogo,
            'website' => $data->website,
            'industry' => $data->industry,
            'company_size' => $data->companySize,
            'founded_year' => $data->foundedYear,
            'description' => $data->description,
            'email' => $data->email,
            'phone' => $data->phone,
            'country' => $data->country,
            'state' => $data->state,
            'city' => $data->city,
            'address' => $data->address,
            'pincode' => $data->pincode,
            'status' => $data->status,
        ]);
    }

    public function getAll(array $filters): LengthAwarePaginator
    {
        return Company::query()
        ->when(
            $filters['search'] ?? null,
            fn ($query, $search) =>
                $query->where('company_name', 'like', "%{$search}%")
        )
        ->orderBy(
            $filters['sort'] ?? 'id',
            $filters['direction'] ?? 'desc'
        )
        ->paginate(
            $filters['per_page'] ?? 10
        );
    }

    public function findById(int $id): Company
    {
        return Company::findOrFail($id);
    }

    public function update(Company $company, CompanyData $data): Company
    {
        $company->fill([
            'company_name' => $data->companyName,
            'company_logo' => $data->companyLogo,
            'website'      => $data->website,
            'industry'     => $data->industry,
            'company_size' => $data->companySize,
            'founded_year' => $data->foundedYear,
            'description'  => $data->description,
            'email'        => $data->email,
            'phone'        => $data->phone,
            'country'      => $data->country,
            'state'        => $data->state,
            'city'         => $data->city,
            'address'      => $data->address,
            'pincode'      => $data->pincode,
            'status'       => $data->status,
        ]);

        $company->save();

        return $company->fresh();
    }

    public function delete(Company $company): void
    {
        $company->delete();
    }
}