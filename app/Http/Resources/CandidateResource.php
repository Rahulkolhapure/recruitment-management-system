<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CandidateResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'full_name' => $this->first_name . ' ' . $this->last_name,

            'email' => $this->email,
            'phone' => $this->phone,

            'total_experience' => $this->total_experience,

            'current_company' => $this->current_company,
            'current_designation' => $this->current_designation,

            'current_ctc' => $this->current_ctc,
            'expected_ctc' => $this->expected_ctc,

            'notice_period' => $this->notice_period,

            'current_location' => $this->current_location,
            'preferred_location' => $this->preferred_location,

            'resume' => $this->resume,
            'resume_url' => $this->resume
            ? asset('storage/' . $this->resume)
            : null,
            'summary' => $this->summary,

            'status' => $this->status,

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}