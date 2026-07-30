<?php

namespace App\Services;

use App\DTO\CandidateData;
use App\Models\Candidate;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;

class CandidateService
{
    /**
     * Create Candidate
     */
    public function create(CandidateData $data): Candidate
    {
        $resumePath = null;

        if ($data->resume) {
            $resumePath = $data->resume->store(
                'resumes',
                'public'
            );
        }

        return Candidate::create([
            'created_by'          => $data->createdBy,
            'first_name'          => $data->firstName,
            'last_name'           => $data->lastName,
            'email'               => $data->email,
            'phone'               => $data->phone,
            'total_experience'    => $data->totalExperience,
            'current_company'     => $data->currentCompany,
            'current_designation' => $data->currentDesignation,
            'current_ctc'         => $data->currentCtc,
            'expected_ctc'        => $data->expectedCtc,
            'notice_period'       => $data->noticePeriod,
            'current_location'    => $data->currentLocation,
            'preferred_location'  => $data->preferredLocation,
            'resume'              => $resumePath,
            'summary'             => $data->summary,
            'status'              => $data->status,
        ]);
    }

    /**
     * Get All Candidates
     */
    public function getAll(array $filters): LengthAwarePaginator
    {
        return Candidate::query()
            ->when(
                $filters['search'] ?? null,
                function ($query, $search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('first_name', 'like', "%{$search}%")
                          ->orWhere('last_name', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%")
                          ->orWhere('phone', 'like', "%{$search}%");
                    });
                }
            )
            ->orderBy(
                $filters['sort'] ?? 'id',
                $filters['direction'] ?? 'desc'
            )
            ->paginate(
                $filters['per_page'] ?? 10
            );
    }

    /**
     * Find Candidate
     */
    public function findById(int $id): Candidate
    {
        return Candidate::findOrFail($id);
    }

    /**
     * Update Candidate
     */
    public function update(Candidate $candidate,CandidateData $data): Candidate 
    {

        $resumePath = $candidate->resume;

        if ($data->resume) {

            if (
                $candidate->resume &&
                Storage::disk('public')->exists($candidate->resume)
            ) {
                Storage::disk('public')->delete(
                    $candidate->resume
                );
            }

            $resumePath = $data->resume->store(
                'resumes',
                'public'
            );
        }

        $candidate->update([
            'first_name'          => $data->firstName,
            'last_name'           => $data->lastName,
            'email'               => $data->email,
            'phone'               => $data->phone,
            'total_experience'    => $data->totalExperience,
            'current_company'     => $data->currentCompany,
            'current_designation' => $data->currentDesignation,
            'current_ctc'         => $data->currentCtc,
            'expected_ctc'        => $data->expectedCtc,
            'notice_period'       => $data->noticePeriod,
            'current_location'    => $data->currentLocation,
            'preferred_location'  => $data->preferredLocation,
            'resume'              => $resumePath,
            'summary'             => $data->summary,
            'status'              => $data->status,
        ]);

        return $candidate->fresh();
    }

    /**
     * Delete Candidate
     */
    public function delete(Candidate $candidate): void
    {
        if (
            $candidate->resume &&
            Storage::disk('public')->exists($candidate->resume)
        ) {
            Storage::disk('public')->delete(
                $candidate->resume
            );
        }

        $candidate->delete();
    }
}