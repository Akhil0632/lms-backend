<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = [
            [
                'name' => 'Web Development Fundamentals',
                'description' => 'Learn the basics of web development including HTML, CSS, and JavaScript. This course covers everything from basic tags to responsive design principles.',
                'thumbnail' => 'thumbnails/web-dev.jpg',
                'content_file' => 'content_files/web-dev-fundamentals.pdf',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Advanced JavaScript',
                'description' => 'Master advanced JavaScript concepts like closures, promises, async/await, and design patterns. Perfect for developers looking to level up their JS skills.',
                'thumbnail' => 'thumbnails/js-advanced.jpg',
                'content_file' => 'content_files/advanced-javascript.pdf',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Laravel 10 Masterclass',
                'description' => 'Build modern web applications with Laravel 10. Learn Eloquent ORM, Blade templating, API development, and deployment strategies.',
                'thumbnail' => 'thumbnails/laravel-course.jpg',
                'content_file' => 'content_files/laravel-masterclass.pdf',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'React & Redux Complete Guide',
                'description' => 'Learn React from scratch and master state management with Redux. Build real-world applications with hooks, context API, and modern React practices.',
                'thumbnail' => 'thumbnails/react-course.jpg',
                'content_file' => 'content_files/react-redux-guide.pdf',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Database Design & SQL',
                'description' => 'Comprehensive guide to database design principles, normalization, and SQL queries. Learn to design efficient databases for any application.',
                'thumbnail' => 'thumbnails/database-course.jpg',
                'content_file' => 'content_files/database-design-sql.pdf',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'DevOps with Docker & Kubernetes',
                'description' => 'Learn containerization with Docker and orchestration with Kubernetes. Deploy scalable applications with CI/CD pipelines.',
                'thumbnail' => 'thumbnails/devops-course.jpg',
                'content_file' => 'content_files/docker-kubernetes.pdf',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mobile App Development with Flutter',
                'description' => 'Build beautiful native mobile apps for iOS and Android using Flutter and Dart. Create responsive UIs and implement native features.',
                'thumbnail' => 'thumbnails/flutter-course.jpg',
                'content_file' => 'content_files/flutter-mobile-dev.pdf',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Python for Data Science',
                'description' => 'Learn Python programming for data analysis, visualization, and machine learning using pandas, NumPy, matplotlib, and scikit-learn.',
                'thumbnail' => 'thumbnails/python-ds-course.jpg',
                'content_file' => 'content_files/python-data-science.pdf',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'AWS Cloud Practitioner',
                'description' => 'Master AWS cloud services including EC2, S3, RDS, Lambda, and more. Prepare for AWS certification and learn cloud best practices.',
                'thumbnail' => 'thumbnails/aws-course.jpg',
                'content_file' => 'content_files/aws-cloud-practitioner.pdf',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'UI/UX Design Principles',
                'description' => 'Learn user interface and user experience design principles. Create wireframes, prototypes, and conduct user research.',
                'thumbnail' => 'thumbnails/uiux-course.jpg',
                'content_file' => 'content_files/ui-ux-design.pdf',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        Course::insert($courses);
    }
}
