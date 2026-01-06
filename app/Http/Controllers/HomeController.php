<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredCourses = [
            [
                'id' => 1,
                'title' => 'Web Development Fundamentals',
                'instructor' => 'John Smith',
                'rating' => 4.8,
                'price' => 49.99,
                'image' => 'https://image.pollinations.ai/prompt/web%20development%20course%20cover%20modern%20professional%20minimalist%20design/800/450'
            ],
            [
                'id' => 2,
                'title' => 'Data Science Essentials',
                'instructor' => 'Sarah Johnson',
                'rating' => 4.7,
                'price' => 59.99,
                'image' => 'https://image.pollinations.ai/prompt/data%20science%20course%20cover%20modern%20professional%20minimalist%20design/800/450'
            ],
            [
                'id' => 3,
                'title' => 'Digital Marketing Mastery',
                'instructor' => 'Michael Brown',
                'rating' => 4.9,
                'price' => 39.99,
                'image' => 'https://image.pollinations.ai/prompt/digital%20marketing%20course%20cover%20modern%20professional%20minimalist%20design/800/450'
            ]
        ];

        $testimonials = [
            [
                'name' => 'Emily Davis',
                'role' => 'Software Engineer',
                'content' => 'This platform transformed my career. The courses are comprehensive and the instructors are top-notch.',
                'image' => 'https://image.pollinations.ai/prompt/professional%20software%20engineer%20headshot%20modern%20business%20portrait/200/200'
            ],
            [
                'name' => 'Robert Wilson',
                'role' => 'Marketing Specialist',
                'content' => 'I learned more in three months here than in my entire previous career. Highly recommend!',
                'image' => 'https://image.pollinations.ai/prompt/professional%20marketing%20specialist%20headshot%20modern%20business%20portrait/200/200'
            ]
        ];

        return view('welcome', compact('featuredCourses', 'testimonials'));
    }

    public function about()
    {
        $teamMembers = [
            [
                'name' => 'Alex Johnson',
                'role' => 'CEO & Founder',
                'bio' => 'Alex is a seasoned education entrepreneur with over 15 years of experience in online learning platforms.',
                'image' => 'https://image.pollinations.ai/prompt/professional%20CEO%20headshot%20modern%20business%20portrait/300/300'
            ],
            [
                'name' => 'Sarah Williams',
                'role' => 'Chief Learning Officer',
                'bio' => 'Sarah brings a wealth of experience in curriculum development and educational technology.',
                'image' => 'https://image.pollinations.ai/prompt/professional%20CLO%20headshot%20modern%20business%20portrait/300/300'
            ],
            [
                'name' => 'Michael Chen',
                'role' => 'Head of Product',
                'bio' => 'Michael leads the product development team, ensuring our platform meets the highest standards.',
                'image' => 'https://image.pollinations.ai/prompt/professional%20product%20manager%20headshot%20modern%20business%20portrait/300/300'
            ]
        ];

        return view('about', compact('teamMembers'));
    }

    public function contact()
    {
        return view('contact');
    }
}