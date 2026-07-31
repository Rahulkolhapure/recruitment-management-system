<?php

namespace App\Http\Controllers\API;

use App\DTO\JobData;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJobRequest;
use App\Http\Requests\UpdateJobRequest;
use App\Http\Resources\JobResource;
use App\Models\Job;
use App\Services\JobService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class JobController extends Controller
{
    public function __construct(
        private JobService $jobService
    ) {
        $this->authorizeResource(Job::class, 'job');
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $jobs = $this->jobService->getAll(
            $request->all()
        );

        return JobResource::collection($jobs);
    }

    public function show(Job $job): JobResource
    {
        return new JobResource($job);
    }

    public function store(StoreJobRequest $request): JsonResponse
    {
        $dto = JobData::fromArray(
            $request->validated(),
            $request->user()->id
        );

        $job = $this->jobService->create($dto);

        return (new JobResource($job))
            ->additional([
                'success' => true,
                'message' => 'Job created successfully.',
            ])
            ->response()
            ->setStatusCode(201);
    }

    public function update(
        UpdateJobRequest $request,
        Job $job
    ): JobResource {

        $dto = JobData::fromArray(
            $request->validated(),
            $job->created_by
        );

        $job = $this->jobService->update(
            $job,
            $dto
        );

        return (new JobResource($job))
            ->additional([
                'success' => true,
                'message' => 'Job updated successfully.',
            ]);
    }

    public function destroy(Job $job): JsonResponse
    {
        $this->jobService->delete($job);

        return response()->json([
            'success' => true,
            'message' => 'Job deleted successfully.',
        ]);
    }
}