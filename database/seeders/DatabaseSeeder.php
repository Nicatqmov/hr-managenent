<?php

namespace Database\Seeders;

use App\Enums\EmploymentType;
use App\Enums\ApplicationStatus;
use App\Enums\UserRole;
use App\Enums\VacancyStatus;
use App\Models\Application;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Optional: also seeds one vacancy with 20 candidate applications.
        // Comment this out if you only want the default demo data.
        $this->call(ApplyToVacanciesSeeder::class);

        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => UserRole::ADMIN,
            'email_verified_at' => now(),
        ]);

        $candidate = User::create([
            'name' => 'John Doe',
            'email' => 'candidate@example.com',
            'password' => Hash::make('password'),
            'role' => UserRole::CANDIDATE,
            'phone' => '+1234567890',
            'location' => 'New York, USA',
            'years_of_experience' => 5,
            'skills' => ['PHP', 'Laravel', 'JavaScript', 'Vue.js', 'MySQL', 'Redis'],
            'education' => 'BSc Computer Science, MIT',
            'profile_completed' => false,
            'email_verified_at' => now(),
        ]);

        $vacancies = [
            [
                'title' => 'Senior Laravel Developer',
                'description' => '<p>We are looking for an experienced Laravel developer to join our team.</p><p>You will be responsible for developing and maintaining web applications using Laravel framework.</p><h3>What you\'ll do:</h3><ul><li>Design and implement new features</li><li>Write clean, maintainable code</li><li>Collaborate with cross-functional teams</li><li>Participate in code reviews</li></ul>',
                'requirements' => "- 5+ years of experience with PHP and Laravel\n- Strong knowledge of MySQL/PostgreSQL\n- Experience with REST APIs\n- Familiarity with Vue.js or React\n- Git version control\n- Strong problem-solving skills\n- Excellent communication skills",
                'location' => 'Remote',
                'employment_type' => EmploymentType::FULL_TIME,
                'salary_min' => 80000,
                'salary_max' => 120000,
            ],
            [
                'title' => 'Full Stack JavaScript Developer',
                'description' => '<p>Join our innovative team as a Full Stack JavaScript Developer.</p><p>Work on exciting projects using modern JavaScript technologies.</p>',
                'requirements' => "- 3+ years of experience with Node.js\n- Proficiency in React or Vue.js\n- Experience with MongoDB or PostgreSQL\n- Knowledge of TypeScript\n- Understanding of CI/CD pipelines",
                'location' => 'San Francisco, CA',
                'employment_type' => EmploymentType::FULL_TIME,
                'salary_min' => 100000,
                'salary_max' => 150000,
            ],
            [
                'title' => 'DevOps Engineer',
                'description' => '<p>We need a skilled DevOps Engineer to help us scale our infrastructure.</p>',
                'requirements' => "- Experience with AWS or GCP\n- Knowledge of Docker and Kubernetes\n- CI/CD pipeline experience\n- Infrastructure as Code (Terraform)\n- Linux administration\n- Monitoring and logging tools",
                'location' => 'Austin, TX',
                'employment_type' => EmploymentType::FULL_TIME,
                'salary_min' => 90000,
                'salary_max' => 140000,
            ],
            [
                'title' => 'Frontend Developer (Part-Time)',
                'description' => '<p>Looking for a talented Frontend Developer for a part-time position.</p>',
                'requirements' => "- 2+ years of frontend development\n- Proficiency in HTML, CSS, JavaScript\n- Experience with React or Vue.js\n- Responsive design skills\n- UI/UX understanding",
                'location' => 'Remote',
                'employment_type' => EmploymentType::PART_TIME,
                'salary_min' => 40000,
                'salary_max' => 60000,
            ],
            [
                'title' => 'Backend Developer Intern',
                'description' => '<p>Great opportunity for students or recent graduates to learn backend development.</p>',
                'requirements' => "- Currently pursuing or completed CS degree\n- Basic knowledge of any programming language\n- Understanding of databases\n- Eagerness to learn\n- Good communication skills",
                'location' => 'London, UK',
                'employment_type' => EmploymentType::INTERNSHIP,
                'salary_min' => 25000,
                'salary_max' => 35000,
            ],
        ];

        $createdVacancies = [];

        foreach ($vacancies as $index => $vacancyData) {
            $vacancy = Vacancy::create([
                'created_by' => $admin->id,
                'title' => $vacancyData['title'],
                'description' => $vacancyData['description'],
                'requirements' => $vacancyData['requirements'],
                'location' => $vacancyData['location'],
                'employment_type' => $vacancyData['employment_type'],
                'salary_min' => $vacancyData['salary_min'],
                'salary_max' => $vacancyData['salary_max'],
                'status' => VacancyStatus::OPEN,
                'published_at' => now()->subDays(rand(1, 30)),
                'deadline' => now()->addDays(rand(14, 60)),
            ]);

            $vacancy->updateKeywords();

            $createdVacancies[] = $vacancy;
        }

        // Seed sample applications for the default candidate across vacancies
        $cvPath = "cvs/{$candidate->id}/john-doe-cv.pdf";
        Storage::disk('local')->put($cvPath, 'Sample CV content for John Doe.');

        $applications = [
            [
                'vacancy' => $createdVacancies[0] ?? null,
                'cover_letter' => 'I am excited to bring my Laravel expertise to your team.',
                'status' => ApplicationStatus::APPLIED,
            ],
            [
                'vacancy' => $createdVacancies[1] ?? null,
                'cover_letter' => 'Full-stack JavaScript experience with a focus on DX.',
                'status' => ApplicationStatus::SCREENING,
            ],
            [
                'vacancy' => $createdVacancies[2] ?? null,
                'cover_letter' => 'DevOps-focused, with a passion for automation.',
                'status' => ApplicationStatus::INTERVIEW,
            ],
        ];

        foreach ($applications as $applicationData) {
            if (!$applicationData['vacancy']) {
                continue;
            }

            Application::create([
                'candidate_id' => $candidate->id,
                'vacancy_id' => $applicationData['vacancy']->id,
                'cv_path' => $cvPath,
                'cv_original_name' => 'john-doe-cv.pdf',
                'cover_letter' => $applicationData['cover_letter'],
                'status' => $applicationData['status'],
            ]);
        }

        $this->command->info('Seeded successfully!');
        $this->command->info('Admin login: admin@example.com / password');
        $this->command->info('Candidate login: candidate@example.com / password');
    }
}