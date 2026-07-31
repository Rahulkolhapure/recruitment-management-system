<?php

namespace App\Http\Controllers\API;

use App\DTO\CandidateData;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCandidateRequest;
use App\Http\Requests\UpdateCandidateRequest;
use App\Http\Resources\CandidateResource;
use App\Models\Candidate;
use App\Services\CandidateService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
class CandidateController extends Controller
{
    public function __construct(
    private CandidateService $candidateService
    ) {
        $this->authorizeResource(Candidate::class, 'candidate');
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $candidates = $this->candidateService->getAll(
            $request->all()
        );

        return CandidateResource::collection($candidates);
    }

    public function show(Candidate $candidate): CandidateResource
    {
        return new CandidateResource($candidate);
    }

    public function store(StoreCandidateRequest $request): JsonResponse
    {
        $dto = CandidateData::fromArray(
            $request->validated(),
            $request->user()->id
        );

        $candidate = $this->candidateService->create($dto);

        return (new CandidateResource($candidate))
            ->additional([
                'success' => true,
                'message' => 'Candidate created successfully.',
            ])
            ->response()
            ->setStatusCode(201);
    }

    public function update(
        UpdateCandidateRequest $request,
        Candidate $candidate
    ): CandidateResource {

        $dto = CandidateData::fromArray(
            $request->validated(),
            $candidate->created_by
        );

        $candidate = $this->candidateService->update(
            $candidate,
            $dto
        );

        return (new CandidateResource($candidate))
            ->additional([
                'success' => true,
                'message' => 'Candidate updated successfully.',
            ]);
    }

    public function destroy(Candidate $candidate): JsonResponse
    {
        $this->candidateService->delete($candidate);

        return response()->json([
            'success' => true,
            'message' => 'Candidate deleted successfully.',
        ]);
    }
}