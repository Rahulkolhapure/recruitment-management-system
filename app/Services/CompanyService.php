<?php

namespace App\Services;

use App\DTO\CompanyData;
use App\Models\Company;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
class CompanyService
{
    public function create(CompanyData $data): Company
    {
        $companyLogo = null;

        if ($data->companyLogo instanceof UploadedFile) {
            $companyLogo = $data->companyLogo->store(
                'company-logos',
                'public'
            );
        }

        return Company::create([
            'user_id' => $data->userId ?? auth()->id(),
            'company_name' => $data->companyName,
            'company_logo' => $companyLogo,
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
        $updateData = [
            'company_name' => $data->companyName,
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
        ];

        if ($data->companyLogo instanceof UploadedFile) {

            // Delete old logo
            if ($company->company_logo) {
                Storage::disk('public')->delete(
                    $company->company_logo
                );
            }

            // Store new logo
            $updateData['company_logo'] = $data->companyLogo->store(
                'company-logos',
                'public'
            );
        }

        $company->fill($updateData);

        $company->save();

        return $company->fresh();
    }

    public function delete(Company $company): void
    {
        // Delete logo when company is deleted
        if ($company->company_logo) {
            Storage::disk('public')->delete(
                $company->company_logo
            );
        }
        
        $company->delete();
    }
}