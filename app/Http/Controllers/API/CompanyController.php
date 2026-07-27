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


class CompanyController extends Controller
{
    public function __construct(
        private CompanyService $companyService
    ) {}

    public function index(Request $request): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        $companies = $this->companyService->getAll(
            $request->all()
        );

        return CompanyResource::collection($companies);
    }

    public function show(Company $company): CompanyResource    {
        // $company = $this->companyService->findById($company->id);

        return new CompanyResource($company);
    }

    public function store(StoreCompanyRequest $request): JsonResponse
    {        
        $dto = CompanyData::fromArray(
            $request->validated()
            // $request->user()->id
        );

        $company = $this->companyService->create($dto);

        return (new CompanyResource($company))
        ->additional([
            'success' => true,
            'message' => 'Company created successfully.',
        ])->response()->setStatusCode(201);
    }

    public function update(UpdateCompanyRequest $request,Company $company): CompanyResource 
    {
        $dto = CompanyData::fromArray(
            $request->validated()
            // $company->created_by
        );

        $company = $this->companyService->update(
            $company,
            $dto
        );

        return (new CompanyResource($company))->additional([
            'success' => true,
            'message' => 'Company updated successfully.',
        ]);
    }

    public function destroy(Company $company): JsonResponse
    {
        $this->companyService->delete($company);

        return response()->json([
            'success' => true,
            'message' => 'Company deleted successfully.',
        ]);
    }
}