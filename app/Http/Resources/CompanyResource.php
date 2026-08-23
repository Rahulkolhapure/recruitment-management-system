<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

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
            'company_logo'  => $this->company_logo,
           // 'company_logo_url'  => $this->company_logo ? Storage::disk('public')->url($this->company_logo) : null,
            'email'         => $this->email,
            'phone'         => $this->phone,
            'website'       => $this->website,
            'status'        => $this->status,
            'industry'      => $this->industry,
            'company_size'  => $this->company_size,
            'founded_year'  => $this->founded_year,
            'description'   => $this->description,
            'country'       => $this->country,
            'state'         => $this->state,
            'city'          => $this->city,
            'address'       => $this->address,
            'pincode'       => $this->pincode,
            'created_at'    => $this->created_at,
        ];
    }
}