<?php

namespace Database\Seeders;

use App\Enums\ApplicationStatus;
use App\Enums\EmploymentType;
use App\Enums\UserRole;
use App\Enums\VacancyStatus;
use App\Models\Application;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ApplyToVacanciesSeeder extends Seeder
{
    public function run(): void
    {
        // Admin (vacancy owner)
        $admin = User::firstOrCreate(
            ['email' => 'admin+apply-to-vacancies@example.com'],
            [
                'name' => 'Admin (ApplyToVacancies)',
                'password' => Hash::make('password'),
                'role' => UserRole::ADMIN,
                'email_verified_at' => now(),
            ]
        );

        // One vacancy
        $vacancy = Vacancy::firstOrCreate(
            ['slug' => 'seed-apply-to-vacancies'],
            [
                'created_by' => $admin->id,
                'title' => 'Seeded Vacancy (20 Applicants)',
                'description' => 'Seed vacancy used to generate 20 candidate applications.',
                'requirements' => "- PHP\n- Laravel\n- SQL\n- Git\n- Problem solving",
                'location' => 'Remote',
                'employment_type' => EmploymentType::FULL_TIME,
                'salary_min' => 70000,
                'salary_max' => 110000,
                'status' => VacancyStatus::OPEN,
                'published_at' => now(),
                'deadline' => now()->addDays(30),
            ]
        );

        $vacancy->updateKeywords();

        // 20 candidate users -> each applies to the vacancy
        for ($i = 1; $i <= 20; $i++) {
            $email = "candidate{$i}+" . Str::lower(Str::random(8)) . '@example.com';

            $candidate = User::create([
                'name' => "Candidate {$i}",
                'email' => $email,
                'password' => Hash::make('password'),
                'role' => UserRole::CANDIDATE,
                'phone' => '+10000000000',
                'location' => 'Remote',
                'years_of_experience' => rand(0, 10),
                'skills' => ['PHP', 'Laravel', 'SQL', 'Git'],
                'education' => 'BSc Computer Science',
                'profile_completed' => true,
                'email_verified_at' => now(),
            ]);

            $cvPath = "cvs/{$candidate->id}/candidate-{$i}-cv.pdf";
            Storage::disk('local')->put($cvPath, "Sample CV content for Candidate {$i}.");

            Application::create([
                'candidate_id' => $candidate->id,
                'vacancy_id' => $vacancy->id,
                'cv_path' => $cvPath,
                'cv_original_name' => "candidate-{$i}-cv.pdf",
                'cover_letter' => "Hello! This is Candidate {$i} applying for {$vacancy->title}.",
                'status' => ApplicationStatus::APPLIED,
            ]);
        }

        $this->command?->info('ApplyToVacanciesSeeder: created 20 candidates and applications for one vacancy.');
    }
}

