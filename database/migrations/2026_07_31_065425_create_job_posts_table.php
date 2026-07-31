<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_posts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->constrained('companies')
                ->cascadeOnDelete();

            $table->foreignId('created_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('title');
            $table->string('job_code')->nullable()->unique();

            $table->longText('description');

            $table->decimal('experience_min', 4, 1)->nullable();
            $table->decimal('experience_max', 4, 1)->nullable();

            $table->decimal('salary_min', 12, 2)->nullable();
            $table->decimal('salary_max', 12, 2)->nullable();

            $table->enum('employment_type', [
                'Full Time',
                'Part Time',
                'Contract',
                'Internship',
                'Freelance',
            ]);

            $table->enum('work_mode', [
                'Onsite',
                'Remote',
                'Hybrid',
            ]);

            $table->unsignedInteger('openings')->default(1);

            $table->string('location')->nullable();

            $table->date('expiry_date')->nullable();

            $table->enum('status', [
                'Draft',
                'Open',
                'Closed',
                'On Hold',
            ])->default('Draft');

            $table->softDeletes();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_posts');
    }
};