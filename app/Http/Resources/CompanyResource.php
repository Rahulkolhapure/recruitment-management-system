<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'company_name'  => $this->company_name,
            'email'         => $this->email,
            'phone'         => $this->phone,
            'website'       => $this->website,
            'status'        => $this->status,
            'created_at'    => $this->created_at,
        ];
    }
}