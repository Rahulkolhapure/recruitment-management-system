<?php

namespace App\Http\Controllers\API;

use App\DTO\CompanyData;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCompanyRequest;
use App\Services\CompanyService;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\CompanyResource;
use Illuminate\Http\Request;
use App\Models\Company;
use App\Http\Requests\UpdateCompanyRequest;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;


class CompanyController extends Controller
{
    public function __construct(
        private CompanyService $companyService
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $companies = $this->companyService->getAll(
            $request->all()
        );

        return CompanyResource::collection($companies);
    }

    public function show(Company $company): CompanyResource    {        

        $this->authorize('view', $company);

        return new CompanyResource($company);
    }

    public function store(StoreCompanyRequest $request): JsonResponse
    {        
        $dto = CompanyData::fromArray(
            $request->validated(),
            $request->user()->id           
        );

        $company = $this->companyService->create($dto);

        return $this->successResponse(
            new CompanyResource($company),
            'Company created successfully.',
            201
        );
    }

    public function update(UpdateCompanyRequest $request, Company $company): JsonResponse
    {
        $this->authorize('update', $company);

        $dto = CompanyData::fromArray(
            $request->validated()
            // $company->created_by
        );

        $company = $this->companyService->update(
            $company,
            $dto
        );

        return $this->successResponse(new CompanyResource($company),
            'Company updated successfully.'
        );
    }

    public function destroy(Company $company): JsonResponse
    {
        $this->authorize('delete', $company);
        
        $this->companyService->delete($company);

        return $this->successMessage(
            'Company deleted successfully.'
        );
    }
}