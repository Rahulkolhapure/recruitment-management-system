<?php

namespace App\Http\Controllers\API;

use App\DTO\CompanyData;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCompanyRequest;
use App\Services\CompanyService;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\CompanyResource;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function __construct(
        private CompanyService $companyService
    ) {}

    public function index(Request $request)
    {
        $companies = $this->companyService->getAll(
            $request->all()
        );

        return CompanyResource::collection($companies);
    }

    public function store(StoreCompanyRequest $request): JsonResponse
    {        
        $dto = CompanyData::fromArray(
            $request->validated(),
            $request->user()->id
        );

        $company = $this->companyService->create($dto);

        return response()->json([
            'success' => true,
            'message' => 'Company created successfully.',
            'data' => $company,
        ], 201);
    }
}