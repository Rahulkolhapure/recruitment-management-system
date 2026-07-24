<?php

namespace App\Http\Controllers\API;

use App\DTO\CompanyData;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCompanyRequest;
use App\Services\CompanyService;
use Illuminate\Http\JsonResponse;

class CompanyController extends Controller
{
    public function __construct(
        private CompanyService $companyService
    ) {}

    public function store(StoreCompanyRequest $request): JsonResponse
    {
        // TODO: Replace with authenticated user after Sanctum is implemented
        // $userId = Auth::id();
        $dto = CompanyData::fromArray(
            $request->validated(),
            auth()->id()
        );

        $company = $this->companyService->create($dto);

        return response()->json([
            'success' => true,
            'message' => 'Company created successfully.',
            'data' => $company,
        ], 201);
    }
}