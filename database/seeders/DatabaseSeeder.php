<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Job;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user (always ensure password is set)
        $admin = User::updateOrCreate(
            ['email' => 'admin@jobportal.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Create employer user (always ensure password is set)
        $employer = User::updateOrCreate(
            ['email' => 'employer@jobportal.com'],
            [
                'name' => 'Tech Corp',
                'password' => Hash::make('password'),
                'role' => 'employer',
            ]
        );

        // Create or update company for employer
        $company = Company::updateOrCreate(
            ['user_id' => $employer->id],
            [
                'name' => 'Tech Corp Pakistan',
                'description' => 'Leading technology company in Pakistan specializing in software development.',
                'website' => 'https://techcorp.pk',
                'location' => 'Karachi, Pakistan',
                'is_verified' => true,
            ]
        );

        // Create job seeker (always ensure password is set)
        $jobSeeker = User::updateOrCreate(
            ['email' => 'jobseeker@jobportal.com'],
            [
                'name' => 'John Doe',
                'password' => Hash::make('password'),
                'role' => 'job_seeker',
            ]
        );

        // Create or update profile for job seeker
        Profile::updateOrCreate(
            ['user_id' => $jobSeeker->id],
            [
                'first_name' => 'John',
                'last_name' => 'Doe',
                'bio' => 'Experienced software developer with 5+ years in web development.',
                'phone' => '+92-300-1234567',
                'location' => 'Lahore, Pakistan',
                'skills' => ['PHP', 'Laravel', 'JavaScript', 'React'],
            ]
        );

        // Create sample jobs (expanded set)
        $jobs = [
            [
                'company_id' => $company->id,
                'title' => 'Senior PHP Developer',
                'description' => 'We are looking for a senior PHP developer to join our team. You will be working on exciting projects using Laravel framework.',
                'location' => 'Karachi, Pakistan',
                'salary_min' => 80000,
                'salary_max' => 120000,
                'job_type' => 'full_time',
                'deadline' => now()->addDays(30),
                'status' => 'approved',
                'requirements' => ['5+ years PHP experience', 'Laravel expertise', 'MySQL knowledge'],
            ],
            [
                'company_id' => $company->id,
                'title' => 'Frontend Developer',
                'description' => 'Join our frontend team to create amazing user experiences with React and modern JavaScript.',
                'location' => 'Lahore, Pakistan',
                'salary_min' => 60000,
                'salary_max' => 90000,
                'job_type' => 'full_time',
                'deadline' => now()->addDays(20),
                'status' => 'approved',
                'requirements' => ['React experience', 'JavaScript', 'CSS/SCSS'],
            ],
            [
                'company_id' => $company->id,
                'title' => 'DevOps Engineer',
                'description' => 'Looking for a DevOps engineer to manage our cloud infrastructure and CI/CD pipelines.',
                'location' => 'Islamabad, Pakistan',
                'salary_min' => 90000,
                'salary_max' => 130000,
                'job_type' => 'full_time',
                'deadline' => now()->addDays(25),
                'status' => 'approved',
                'requirements' => ['AWS/Azure experience', 'Docker', 'Kubernetes'],
            ],
            [
                'company_id' => $company->id,
                'title' => 'Full Stack Engineer',
                'description' => 'Develop and maintain full stack applications in a fast-paced agile environment.',
                'location' => 'Rawalpindi, Pakistan',
                'salary_min' => 85000,
                'salary_max' => 115000,
                'job_type' => 'full_time',
                'deadline' => now()->addDays(18),
                'status' => 'approved',
                'requirements' => ['JavaScript', 'PHP', 'APIs', 'SQL'],
            ],
            [
                'company_id' => $company->id,
                'title' => 'Mobile App Developer (iOS)',
                'description' => 'Build scalable and high-performance iOS applications used by millions of users.',
                'location' => 'Faisalabad, Pakistan',
                'salary_min' => 75000,
                'salary_max' => 105000,
                'job_type' => 'full_time',
                'deadline' => now()->addDays(22),
                'status' => 'approved',
                'requirements' => ['Swift', 'iOS SDK', 'REST APIs'],
            ],
            [
                'company_id' => $company->id,
                'title' => 'Android Developer',
                'description' => 'Design and implement Android apps with clean architecture and excellent UX.',
                'location' => 'Multan, Pakistan',
                'salary_min' => 78000,
                'salary_max' => 110000,
                'job_type' => 'full_time',
                'deadline' => now()->addDays(28),
                'status' => 'approved',
                'requirements' => ['Kotlin', 'Android SDK', 'Jetpack'],
            ],
            [
                'company_id' => $company->id,
                'title' => 'Data Scientist',
                'description' => 'Analyze complex datasets to help drive product decisions and improve customer experiences.',
                'location' => 'Peshawar, Pakistan',
                'salary_min' => 95000,
                'salary_max' => 140000,
                'job_type' => 'full_time',
                'deadline' => now()->addDays(27),
                'status' => 'approved',
                'requirements' => ['Python', 'Machine Learning', 'SQL', 'Statistics'],
            ],
            [
                'company_id' => $company->id,
                'title' => 'UX/UI Designer',
                'description' => 'Create intuitive user interfaces and delightful experiences across web and mobile products.',
                'location' => 'Quetta, Pakistan',
                'salary_min' => 65000,
                'salary_max' => 95000,
                'job_type' => 'full_time',
                'deadline' => now()->addDays(10),
                'status' => 'approved',
                'requirements' => ['Figma', 'Design Systems', 'User Research'],
            ],
            [
                'company_id' => $company->id,
                'title' => 'Product Manager',
                'description' => 'Lead product strategy and collaborate with engineering to deliver impactful features.',
                'location' => 'Sialkot, Pakistan',
                'salary_min' => 90000,
                'salary_max' => 130000,
                'job_type' => 'full_time',
                'deadline' => now()->addDays(16),
                'status' => 'approved',
                'requirements' => ['Roadmapping', 'Stakeholder Management', 'Agile'],
            ],
            [
                'company_id' => $company->id,
                'title' => 'Quality Assurance Engineer',
                'description' => 'Develop test plans and automate testing to improve product quality.',
                'location' => 'Gujranwala, Pakistan',
                'salary_min' => 70000,
                'salary_max' => 95000,
                'job_type' => 'full_time',
                'deadline' => now()->addDays(21),
                'status' => 'approved',
                'requirements' => ['Selenium', 'Test Automation', 'QA methodologies'],
            ],
            [
                'company_id' => $company->id,
                'title' => 'Cybersecurity Analyst',
                'description' => 'Protect systems and data with security monitoring and incident response.',
                'location' => 'Hyderabad, Pakistan',
                'salary_min' => 85000,
                'salary_max' => 120000,
                'job_type' => 'full_time',
                'deadline' => now()->addDays(35),
                'status' => 'approved',
                'requirements' => ['Network Security', 'SIEM', 'Incident Response'],
            ],
            [
                'company_id' => $company->id,
                'title' => 'Backend Developer (Node.js)',
                'description' => 'Build scalable backend services using Node.js and microservices architecture.',
                'location' => 'Bahawalpur, Pakistan',
                'salary_min' => 85000,
                'salary_max' => 115000,
                'job_type' => 'full_time',
                'deadline' => now()->addDays(19),
                'status' => 'approved',
                'requirements' => ['Node.js', 'Express', 'NoSQL'],
            ],
            [
                'company_id' => $company->id,
                'title' => 'Technical Writer',
                'description' => 'Create clear technical documentation to support engineering and product teams.',
                'location' => 'Sargodha, Pakistan',
                'salary_min' => 60000,
                'salary_max' => 85000,
                'job_type' => 'full_time',
                'deadline' => now()->addDays(23),
                'status' => 'approved',
                'requirements' => ['Technical writing', 'API documentation', 'Communication'],
            ],
            [
                'company_id' => $company->id,
                'title' => 'Cloud Architect',
                'description' => 'Design and optimize cloud infrastructure for scalable applications.',
                'location' => 'Abbottabad, Pakistan',
                'salary_min' => 120000,
                'salary_max' => 160000,
                'job_type' => 'full_time',
                'deadline' => now()->addDays(32),
                'status' => 'approved',
                'requirements' => ['AWS', 'Cloud Architecture', 'Infrastructure as Code'],
            ],
            [
                'company_id' => $company->id,
                'title' => 'Data Engineer',
                'description' => 'Build and maintain data pipelines and data warehouses for analytics.',
                'location' => 'Mardan, Pakistan',
                'salary_min' => 95000,
                'salary_max' => 135000,
                'job_type' => 'full_time',
                'deadline' => now()->addDays(26),
                'status' => 'approved',
                'requirements' => ['ETL', 'Big Data', 'SQL', 'Python'],
            ],
            [
                'company_id' => $company->id,
                'title' => 'Sales Engineer',
                'description' => 'Work with sales teams to deliver technical demos and solution proposals.',
                'location' => 'Dera Ismail Khan, Pakistan',
                'salary_min' => 75000,
                'salary_max' => 105000,
                'job_type' => 'full_time',
                'deadline' => now()->addDays(14),
                'status' => 'approved',
                'requirements' => ['Technical sales', 'Product demos', 'Client communication'],
            ],
            [
                'company_id' => $company->id,
                'title' => 'Marketing Manager',
                'description' => 'Drive growth through digital marketing campaigns and branding initiatives.',
                'location' => 'Larkana, Pakistan',
                'salary_min' => 70000,
                'salary_max' => 100000,
                'job_type' => 'full_time',
                'deadline' => now()->addDays(17),
                'status' => 'approved',
                'requirements' => ['SEO', 'Content marketing', 'Analytics'],
            ],
            [
                'company_id' => $company->id,
                'title' => 'Customer Success Manager',
                'description' => 'Support customers to ensure product adoption and satisfaction.',
                'location' => 'Sukkur, Pakistan',
                'salary_min' => 65000,
                'salary_max' => 90000,
                'job_type' => 'full_time',
                'deadline' => now()->addDays(21),
                'status' => 'approved',
                'requirements' => ['Customer support', 'Communication', 'SaaS experience'],
            ],
            [
                'company_id' => $company->id,
                'title' => 'HR Coordinator',
                'description' => 'Assist with hiring, onboarding, and employee engagement activities.',
                'location' => 'Sheikhupura, Pakistan',
                'salary_min' => 50000,
                'salary_max' => 70000,
                'job_type' => 'full_time',
                'deadline' => now()->addDays(15),
                'status' => 'approved',
                'requirements' => ['Recruiting', 'HR systems', 'Communication'],
            ],
            [
                'company_id' => $company->id,
                'title' => 'Finance Analyst',
                'description' => 'Perform financial analysis and budgeting to help drive business performance.',
                'location' => 'Jhelum, Pakistan',
                'salary_min' => 70000,
                'salary_max' => 95000,
                'job_type' => 'full_time',
                'deadline' => now()->addDays(19),
                'status' => 'approved',
                'requirements' => ['Financial modeling', 'Excel', 'Reporting'],
            ],
            [
                'company_id' => $company->id,
                'title' => 'Content Strategist',
                'description' => 'Plan and produce content that drives engagement across channels.',
                'location' => 'Sahiwal, Pakistan',
                'salary_min' => 65000,
                'salary_max' => 90000,
                'job_type' => 'full_time',
                'deadline' => now()->addDays(12),
                'status' => 'approved',
                'requirements' => ['Content planning', 'Editorial calendars', 'SEO'],
            ],
            [
                'company_id' => $company->id,
                'title' => 'Customer Support Specialist',
                'description' => 'Provide exceptional support to customers through chat, email, and phone.',
                'location' => 'Okara, Pakistan',
                'salary_min' => 45000,
                'salary_max' => 65000,
                'job_type' => 'full_time',
                'deadline' => now()->addDays(18),
                'status' => 'approved',
                'requirements' => ['Customer service', 'CRM tools', 'Problem solving'],
            ],
            [
                'company_id' => $company->id,
                'title' => 'Social Media Manager',
                'description' => 'Manage social media accounts and campaigns to grow brand awareness.',
                'location' => 'Kasur, Pakistan',
                'salary_min' => 60000,
                'salary_max' => 85000,
                'job_type' => 'full_time',
                'deadline' => now()->addDays(29),
                'status' => 'approved',
                'requirements' => ['Social media strategy', 'Content creation', 'Analytics'],
            ],
            [
                'company_id' => $company->id,
                'title' => 'Business Analyst',
                'description' => 'Work with stakeholders to define requirements and deliver business value.',
                'location' => 'Wah Cantonment, Pakistan',
                'salary_min' => 80000,
                'salary_max' => 110000,
                'job_type' => 'full_time',
                'deadline' => now()->addDays(24),
                'status' => 'approved',
                'requirements' => ['Business analysis', 'Stakeholder management', 'UAT'],
            ],
            [
                'company_id' => $company->id,
                'title' => 'Technical Support Engineer',
                'description' => 'Assist customers with technical issues and provide product guidance.',
                'location' => 'Chiniot, Pakistan',
                'salary_min' => 55000,
                'salary_max' => 78000,
                'job_type' => 'full_time',
                'deadline' => now()->addDays(28),
                'status' => 'approved',
                'requirements' => ['Troubleshooting', 'Technical support', 'Communication'],
            ],
        ];

        foreach ($jobs as $jobData) {
            Job::firstOrCreate([
                'company_id' => $jobData['company_id'],
                'title' => $jobData['title'],
            ], $jobData);
        }
    }
}
