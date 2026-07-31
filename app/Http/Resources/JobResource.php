<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JobResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'company_id' => $this->company_id,
            'company_name' => $this->company?->company_name,

            'title' => $this->title,
            'job_code' => $this->job_code,
            'description' => $this->description,

            'experience_min' => $this->experience_min,
            'experience_max' => $this->experience_max,

            'salary_min' => $this->salary_min,
            'salary_max' => $this->salary_max,

            'employment_type' => $this->employment_type,
            'work_mode' => $this->work_mode,

            'openings' => $this->openings,

            'location' => $this->location,

            'expiry_date' => $this->expiry_date,

            'status' => $this->status,

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}