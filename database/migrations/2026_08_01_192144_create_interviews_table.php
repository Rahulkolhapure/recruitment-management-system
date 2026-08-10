<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interviews', function (Blueprint $table) {

            $table->id();

            $table->foreignId('job_application_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('created_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('round');

            $table->string('interviewer_name');

            $table->string('interviewer_email')
                ->nullable();

            $table->enum('mode', [
                'Online',
                'Offline',
            ]);

            $table->dateTime('scheduled_at');

            $table->string('location')
                ->nullable();

            $table->text('feedback')
                ->nullable();

            $table->enum('result', [
                'Pending',
                'Pass',
                'Fail',
            ])->default('Pending');

            $table->softDeletes();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interviews');
    }
};