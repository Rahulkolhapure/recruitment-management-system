<?php

namespace App\Providers;

use App\Models\Candidate;
use App\Models\Company;
use App\Policies\CandidatePolicy;
use App\Policies\CompanyPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use App\Models\Job;
use App\Policies\JobPolicy;
use App\Models\JobApplication;
use App\Policies\JobApplicationPolicy;
use App\Models\Interview;
use App\Policies\InterviewPolicy;
class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(
            Company::class,
            CompanyPolicy::class
        );

        Gate::policy(
            Candidate::class,
            CandidatePolicy::class
        );

        Gate::policy(
            Job::class,
            JobPolicy::class
        );

        Gate::policy(
            JobApplication::class,
            JobApplicationPolicy::class
        );

        Gate::policy(
            Interview::class,
            InterviewPolicy::class
        );
    }
}