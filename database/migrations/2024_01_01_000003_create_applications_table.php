<?php

use App\Enums\ApplicationStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('vacancy_id')->constrained('vacancies')->cascadeOnDelete();
            $table->string('cv_path');
            $table->string('cv_original_name');
            $table->text('cover_letter')->nullable();
            $table->string('status')->default(ApplicationStatus::APPLIED->value);
            $table->decimal('screening_score', 5, 2)->nullable();
            $table->json('screening_details')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamp('screened_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['candidate_id', 'vacancy_id']);
            $table->index(['vacancy_id', 'status']);
            $table->index(['candidate_id', 'status']);
            $table->index('screening_score');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
