<?php

namespace App\Http\Controllers\API;

use App\DTO\JobApplicationData;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJobApplicationRequest;
use App\Http\Requests\UpdateJobApplicationRequest;
use App\Http\Resources\JobApplicationResource;
use App\Models\JobApplication;
use App\Services\JobApplicationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class JobApplicationController extends Controller
{
    public function __construct(
        private JobApplicationService $jobApplicationService
    ) {
        $this->authorizeResource(
            JobApplication::class,
            'job_application'
        );
    }

    public function index(
        Request $request
    ): AnonymousResourceCollection {

        $jobApplications = $this->jobApplicationService->getAll(
            $request->all()
        );

        return JobApplicationResource::collection(
            $jobApplications
        );
    }

    public function show(
        JobApplication $jobApplication
    ): JobApplicationResource {

        return new JobApplicationResource(
            $jobApplication->load([
                'candidate',
                'job.company',
                'creator',
            ])
        );
    }

    public function store(
        StoreJobApplicationRequest $request
    ): JsonResponse {

        $dto = JobApplicationData::fromArray(
            $request->validated(),
            $request->user()->id
        );

        $jobApplication = $this->jobApplicationService->create(
            $dto
        );

        return (new JobApplicationResource(
            $jobApplication->load([
                'candidate',
                'job.company',
                'creator',
            ])
        ))
            ->additional([
                'success' => true,
                'message' => 'Job application created successfully.',
            ])
            ->response()
            ->setStatusCode(201);
    }

    public function update(
        UpdateJobApplicationRequest $request,
        JobApplication $jobApplication
    ): JobApplicationResource {

        $dto = JobApplicationData::fromArray(
            $request->validated(),
            $jobApplication->created_by
        );

        $jobApplication = $this->jobApplicationService->update(
            $jobApplication,
            $dto
        );

        return (new JobApplicationResource(
            $jobApplication
        ))
            ->additional([
                'success' => true,
                'message' => 'Job application updated successfully.',
            ]);
    }

    public function destroy(
        JobApplication $jobApplication
    ): JsonResponse {

        $this->jobApplicationService->delete(
            $jobApplication
        );

        return response()->json([
            'success' => true,
            'message' => 'Job application deleted successfully.',
        ]);
    }
}