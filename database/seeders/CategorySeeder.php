<?php

namespace Database\seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Web Programming',
                'slug' => 'web-programming',
                'color' => 'bg-red-200',
            ],
            [
                'name' => 'Web Design',
                'slug' => 'web-design',
                'color' => 'bg-green-200',
            ],
            [
                'name' => 'Artificial Intelligence',
                'slug' => 'artificial-intelligence',
                'color' => 'bg-blue-200',
            ],
            [
                'name' => 'Mobile Development',
                'slug' => 'mobile-development',
                'color' => 'bg-purple-200',
            ],
            [
                'name' => 'Cybersecurity',
                'slug' => 'cybersecurity',
                'color' => 'bg-orange-200',
            ],
            [
                'name' => 'Database',
                'slug' => 'database',
                'color' => 'bg-yellow-200',
            ],
            [
                'name' => 'Software Engineering',
                'slug' => 'software-engineering',
                'color' => 'bg-indigo-200',
            ],
            [
                'name' => 'Cloud Computing',
                'slug' => 'cloud-computing',
                'color' => 'bg-cyan-200',
            ],
            [
                'name' => 'UI/UX Design',
                'slug' => 'ui-ux-design',
                'color' => 'bg-pink-200',
            ],
            [
                'name' => 'Data Science',
                'slug' => 'data-science',
                'color' => 'bg-teal-200',
            ],
            [
                'name' => 'Programming Fundamentals',
                'slug' => 'programming-fundamentals',
                'color' => 'bg-lime-200',
            ],
            [
                'name' => 'DevOps',
                'slug' => 'devops',
                'color' => 'bg-rose-200',
            ],
            [
                'name' => 'Technology',
                'slug' => 'technology',
                'color' => 'bg-sky-200',
            ],
            [
                'name' => 'Tutorials',
                'slug' => 'tutorials',
                'color' => 'bg-amber-200',
            ],
            [
                'name' => 'Personal Development',
                'slug' => 'personal-development',
                'color' => 'bg-violet-200',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
