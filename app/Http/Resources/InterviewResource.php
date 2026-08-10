<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InterviewResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'job_application' => $this->whenLoaded(
                'jobApplication',
                function () {
                    return [
                        'id' => $this->jobApplication->id,

                        'candidate' => $this->jobApplication->candidate
                            ? [
                                'id' => $this->jobApplication->candidate->id,
                                'name' => $this->jobApplication->candidate->first_name
                                    . ' '
                                    . $this->jobApplication->candidate->last_name,
                                'email' => $this->jobApplication->candidate->email,
                            ]
                            : null,

                        'job' => $this->jobApplication->job
                            ? [
                                'id' => $this->jobApplication->job->id,
                                'title' => $this->jobApplication->job->title,
                                'job_code' => $this->jobApplication->job->job_code,
                            ]
                            : null,
                    ];
                }
            ),

            'round' => $this->round,

            'interviewer_name' => $this->interviewer_name,

            'interviewer_email' => $this->interviewer_email,

            'mode' => $this->mode,

            'scheduled_at' => $this->scheduled_at,

            'location' => $this->location,

            'feedback' => $this->feedback,

            'result' => $this->result,

            'created_at' => $this->created_at,

            'updated_at' => $this->updated_at,
        ];
    }
}