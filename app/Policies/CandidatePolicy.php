<?php

namespace App\Policies;

use App\Models\Candidate;
use App\Models\User;

class CandidatePolicy
{
    /**
     * Determine whether the user can view any candidates.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the candidate.
     */
    public function view(User $user, Candidate $candidate): bool
    {
        return $user->id === $candidate->created_by;
    }

    /**
     * Determine whether the user can create candidates.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the candidate.
     */
    public function update(User $user, Candidate $candidate): bool
    {
        return $user->id === $candidate->created_by;
    }

    /**
     * Determine whether the user can delete the candidate.
     */
    public function delete(User $user, Candidate $candidate): bool
    {
        return $user->id === $candidate->created_by;
    }

    /**
     * Determine whether the user can restore the candidate.
     */
    public function restore(User $user, Candidate $candidate): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the candidate.
     */
    public function forceDelete(User $user, Candidate $candidate): bool
    {
        return false;
    }
}