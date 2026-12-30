<?php

namespace Database\Seeders;

use App\Models\Career;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CareerSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(['name' => 'Sales']);

        $jobs = [
            'Team Leader — Real Estate Sales & Business Development' => [
                'Lead and coach the sales team',
                'Plan sales targets and review progress',
                'Build new business relationships and support deal closures',
            ],
            'Assistant Manager — Real Estate Sales & Client Advisory' => [
                'Advise clients on suitable properties',
                'Arrange site visits and handle negotiations',
                'Support the sales team with follow-ups and documentation',
            ],
            'Senior Real Estate Sales Executive — Commercial & Residential Properties' => [
                'Handle commercial and residential property enquiries',
                'Conduct site visits and close sales',
                'Guide junior team members',
            ],
            'Real Estate Sales Executive — Commercial & Residential Properties' => [
                'Contact leads and understand their requirements',
                'Present properties and arrange site visits',
                'Keep client records updated',
            ],
            'Telecaller — Real Estate Lead Generation & Client Follow-Up' => [
                'Call new leads and note their requirements',
                'Follow up with existing enquiries',
                'Schedule site visits for the sales team',
            ],
        ];

        foreach ($jobs as $title => $points) {
            $list = implode('', array_map(fn ($p) => '<li>' . e($p) . '</li>', $points));

            // Pehle se maujood job ko nahi badlega
            Career::firstOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'title' => $title,
                    'category_id' => $category->id,
                    'content' => "<h3>Key Responsibilities</h3><ul>{$list}</ul>",
                    'is_published' => false,
                ]
            );
        }
    }
}
