<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title'       => 'Medhiwa',
                'slug'        => 'medhiwa',
                'category'    => 'Healthcare Management System',
                'icon'        => '🏥',
                'year'        => '2024 — Present',
                'summary'     => 'Healthcare platform for patient onboarding, appointments and clinical data management.',
                'description' => 'Built a healthcare management platform supporting patient onboarding, appointment workflows and clinical data management. Implemented patient profiles, visit history, consultation records and follow-up tracking. Developed 20+ RESTful APIs for secure communication between hospital modules, deployed on AWS EC2 with secure medical document storage on Amazon S3.',
                'tech'        => ['Laravel', 'PHP', 'MySQL', 'REST APIs', 'AWS EC2', 'Amazon S3', 'AJAX'],
                'metrics'     => ['20+ RESTful APIs', 'AWS EC2 + S3', 'Secure clinical data'],
                'sort_order'  => 1,
            ],
            [
                'title'       => 'Demostop',
                'slug'        => 'demostop',
                'category'    => 'Digital Service Platform',
                'icon'        => '🛠️',
                'year'        => '2024 — 2025',
                'summary'     => 'Custom admin panel and real-time backend workflows for managing users, services and content.',
                'description' => 'Architected a custom admin panel to manage users, services and platform content. Built backend workflows powering real-time service management and ReactJS interfaces connected with backend services. Refined MySQL structures and enforced role-based access control to improve administrative efficiency.',
                'tech'        => ['Laravel', 'ReactJS', 'REST APIs', 'MySQL'],
                'metrics'     => ['Role-based access', 'Real-time workflows', 'Custom admin panel'],
                'sort_order'  => 2,
            ],
            [
                'title'       => 'Rider Rally',
                'slug'        => 'rider-rally',
                'category'    => 'Event & Identity Platform',
                'icon'        => '🏍️',
                'year'        => '2024 — 2025',
                'summary'     => 'Authentication, QR-based identity verification and reporting for 300+ participants.',
                'description' => 'Implemented authentication and reporting modules for 300+ participants. Generated 500+ QR codes for identity verification and event workflows, automated credential distribution (reducing manual operations by 90%), and introduced QR-based check-ins that cut participant wait time by 60%.',
                'tech'        => ['Laravel', 'REST APIs', 'MySQL', 'AJAX', 'jQuery'],
                'metrics'     => ['300+ participants', '500+ QR codes', '-90% manual work'],
                'sort_order'  => 3,
            ],
            [
                'title'       => 'Assessment Suite',
                'slug'        => 'assessment-suite',
                'category'    => 'India-List · Benchmark · CA · Wellness-DNI',
                'icon'        => '📊',
                'year'        => '2023 — 2024',
                'summary'     => 'Scalable backend across 5+ client apps with 15+ APIs for enterprise survey clients.',
                'description' => 'Provided scalable backend services using Laravel and CakePHP across 5+ client applications. Engineered 15+ RESTful APIs for reliable real-time data synchronization, optimized ReactJS interfaces (+20% render speed), and managed high-volume transactional workflows supporting 100+ enterprise survey clients.',
                'tech'        => ['Laravel', 'CakePHP', 'ReactJS', 'REST APIs', 'AJAX', 'MySQL'],
                'metrics'     => ['15+ RESTful APIs', '100+ enterprise clients', '+20% render speed'],
                'sort_order'  => 4,
            ],
        ];

        foreach ($projects as $data) {
            Project::updateOrCreate(['slug' => $data['slug']], $data);
        }
    }
}
