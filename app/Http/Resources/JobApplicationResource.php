<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JobApplicationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [

            'id' => $this->id,

            'candidate' => [
                'id' => $this->candidate?->id,
                'name' => trim(
                    ($this->candidate?->first_name ?? '') . ' ' .
                    ($this->candidate?->last_name ?? '')
                ),
                'email' => $this->candidate?->email,
            ],

            'job' => [
                'id' => $this->job?->id,
                'title' => $this->job?->title,
                'job_code' => $this->job?->job_code,
            ],

            'company' => [
                'id' => $this->job?->company?->id,
                'name' => $this->job?->company?->company_name,
            ],

            'applied_at' => $this->applied_at,

            'status' => $this->status,

            'source' => $this->source,

            'notes' => $this->notes,

            'created_at' => $this->created_at,

            'updated_at' => $this->updated_at,
        ];
    }
}