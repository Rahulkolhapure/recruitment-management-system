<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_applications', function (Blueprint $table) {

            $table->id();

            $table->foreignId('candidate_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('job_id')
                ->constrained('job_posts')
                ->cascadeOnDelete();

            $table->foreignId('created_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->date('applied_at');

            $table->enum('status', [
                'Applied',
                'Screening',
                'Interview',
                'Selected',
                'Offered',
                'Joined',
                'Rejected',
            ])->default('Applied');

            $table->string('source')->nullable();

            $table->text('notes')->nullable();

            $table->softDeletes();

            $table->timestamps();

            // Prevent duplicate applications for the same job
            $table->unique([
                'candidate_id',
                'job_id'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};