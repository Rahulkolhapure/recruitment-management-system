<?php

namespace App\Http\Controllers\API;

use App\DTO\InterviewData;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInterviewRequest;
use App\Http\Requests\UpdateInterviewRequest;
use App\Http\Resources\InterviewResource;
use App\Models\Interview;
use App\Services\InterviewService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class InterviewController extends Controller
{
    public function __construct(
        private InterviewService $interviewService
    ) {
        $this->authorizeResource(
            Interview::class,
            'interview'
        );
    }    

    public function index(
        Request $request
    ): AnonymousResourceCollection {

        $interviews = $this->interviewService->getAll(
            $request->all()
        );

        return InterviewResource::collection(
            $interviews
        );
    }

    public function show(
        Interview $interview
    ): InterviewResource {

        $interview = $this->interviewService->find(
            $interview->id
        );

        return new InterviewResource($interview);
    }

    public function store(
        StoreInterviewRequest $request
    ): InterviewResource {       
        
        $dto = InterviewData::fromArray(
            $request->validated(),
            $request->user()->id
        );

        $interview = $this->interviewService->create(
            $dto
        );

        return (new InterviewResource($interview))
            ->additional([
                'success' => true,
                'message' => 'Interview scheduled successfully.',
            ]);
    }

    public function update(
        UpdateInterviewRequest $request,
        Interview $interview
    ): InterviewResource {

        $dto = InterviewData::fromArray(
            $request->validated(),
            $interview->created_by
        );

        $interview = $this->interviewService->update(
            $interview,
            $dto
        );

        return (new InterviewResource($interview))
            ->additional([
                'success' => true,
                'message' => 'Interview updated successfully.',
            ]);
    }

    public function destroy(
        Interview $interview
    ) {
        $this->interviewService->delete(
            $interview
        );

        return response()->json([
            'success' => true,
            'message' => 'Interview deleted successfully.',
        ]);
    }
}