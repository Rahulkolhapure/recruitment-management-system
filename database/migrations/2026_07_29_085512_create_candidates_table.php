<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();

            $table->foreignId('created_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('first_name');
            $table->string('last_name');

            $table->string('email')->unique();
            $table->string('phone', 20)->nullable();

            $table->decimal('total_experience', 4, 1)->default(0);

            $table->string('current_company')->nullable();
            $table->string('current_designation')->nullable();

            $table->decimal('current_ctc', 10, 2)->nullable();
            $table->decimal('expected_ctc', 10, 2)->nullable();

            $table->integer('notice_period')->nullable();

            $table->string('current_location')->nullable();
            $table->string('preferred_location')->nullable();

            $table->string('resume')->nullable();

            $table->text('summary')->nullable();

            $table->enum('status', [
                'New',
                'Screening',
                'Interview',
                'Selected',
                'Rejected',
                'On Hold'
            ])->default('New');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};