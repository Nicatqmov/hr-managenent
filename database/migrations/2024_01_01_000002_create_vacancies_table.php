<?php

use App\Enums\EmploymentType;
use App\Enums\VacancyStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vacancies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('requirements');
            $table->json('requirements_keywords')->nullable();
            $table->string('location');
            $table->string('employment_type')->default(EmploymentType::FULL_TIME->value);
            $table->string('status')->default(VacancyStatus::DRAFT->value);
            $table->decimal('salary_min', 10, 2)->nullable();
            $table->decimal('salary_max', 10, 2)->nullable();
            $table->string('salary_currency', 3)->default('USD');
            $table->date('deadline')->nullable();
            $table->json('pipeline_stages')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'published_at']);
            $table->index('employment_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vacancies');
    }
};