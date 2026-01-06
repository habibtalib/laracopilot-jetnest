<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $stats = [
            'total_courses' => 42,
            'active_instructors' => 18,
            'enrolled_students' => 1245,
            'completed_certificates' => 876
        ];

        $recentActivity = [
            ['action' => 'New course added', 'time' => '2 hours ago', 'user' => 'Sarah Johnson'],
            ['action' => 'Student enrolled', 'time' => '5 hours ago', 'user' => 'Michael Brown'],
            ['action' => 'Certificate issued', 'time' => '1 day ago', 'user' => 'Emily Davis'],
            ['action' => 'Instructor approved', 'time' => '2 days ago', 'user' => 'Robert Wilson']
        ];

        $topCourses = [
            ['title' => 'Web Development Fundamentals', 'enrollments' => 345, 'completion_rate' => 87],
            ['title' => 'Data Science Essentials', 'enrollments' => 289, 'completion_rate' => 76],
            ['title' => 'Digital Marketing Mastery', 'enrollments' => 412, 'completion_rate' => 92]
        ];

        return view('admin.dashboard', compact('stats', 'recentActivity', 'topCourses'));
    }

    public function courses()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $courses = [
            [
                'id' => 1,
                'title' => 'Web Development Fundamentals',
                'instructor' => 'John Smith',
                'category' => 'Technology',
                'status' => 'Published',
                'enrollments' => 345,
                'completion_rate' => 87
            ],
            [
                'id' => 2,
                'title' => 'Data Science Essentials',
                'instructor' => 'Sarah Johnson',
                'category' => 'Technology',
                'status' => 'Published',
                'enrollments' => 289,
                'completion_rate' => 76
            ],
            [
                'id' => 3,
                'title' => 'Digital Marketing Mastery',
                'instructor' => 'Michael Brown',
                'category' => 'Business',
                'status' => 'Published',
                'enrollments' => 412,
                'completion_rate' => 92
            ],
            [
                'id' => 4,
                'title' => 'Python for Beginners',
                'instructor' => 'Emily Davis',
                'category' => 'Technology',
                'status' => 'Draft',
                'enrollments' => 0,
                'completion_rate' => 0
            ],
            [
                'id' => 5,
                'title' => 'Advanced Excel Techniques',
                'instructor' => 'Robert Wilson',
                'category' => 'Business',
                'status' => 'Pending Review',
                'enrollments' => 12,
                'completion_rate' => 45
            ]
        ];

        return view('admin.courses', compact('courses'));
    }

    public function instructors()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $instructors = [
            [
                'id' => 1,
                'name' => 'John Smith',
                'email' => 'john.smith@learning.com',
                'courses' => 5,
                'students' => 876,
                'rating' => 4.8,
                'status' => 'Active'
            ],
            [
                'id' => 2,
                'name' => 'Sarah Johnson',
                'email' => 'sarah.johnson@learning.com',
                'courses' => 7,
                'students' => 1023,
                'rating' => 4.9,
                'status' => 'Active'
            ],
            [
                'id' => 3,
                'name' => 'Michael Brown',
                'email' => 'michael.brown@learning.com',
                'courses' => 3,
                'students' => 456,
                'rating' => 4.7,
                'status' => 'Active'
            ],
            [
                'id' => 4,
                'name' => 'Emily Davis',
                'email' => 'emily.davis@learning.com',
                'courses' => 2,
                'students' => 189,
                'rating' => 4.6,
                'status' => 'Pending'
            ],
            [
                'id' => 5,
                'name' => 'Robert Wilson',
                'email' => 'robert.wilson@learning.com',
                'courses' => 4,
                'students' => 345,
                'rating' => 4.5,
                'status' => 'Suspended'
            ]
        ];

        return view('admin.instructors', compact('instructors'));
    }

    public function students()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $students = [
            [
                'id' => 1,
                'name' => 'Alex Johnson',
                'email' => 'alex.johnson@student.com',
                'courses' => 3,
                'certificates' => 2,
                'last_activity' => '2 days ago',
                'status' => 'Active'
            ],
            [
                'id' => 2,
                'name' => 'Sarah Williams',
                'email' => 'sarah.williams@student.com',
                'courses' => 5,
                'certificates' => 3,
                'last_activity' => '1 day ago',
                'status' => 'Active'
            ],
            [
                'id' => 3,
                'name' => 'Michael Chen',
                'email' => 'michael.chen@student.com',
                'courses' => 2,
                'certificates' => 1,
                'last_activity' => '3 days ago',
                'status' => 'Active'
            ],
            [
                'id' => 4,
                'name' => 'Emily Taylor',
                'email' => 'emily.taylor@student.com',
                'courses' => 4,
                'certificates' => 2,
                'last_activity' => '5 days ago',
                'status' => 'Inactive'
            ],
            [
                'id' => 5,
                'name' => 'David Kim',
                'email' => 'david.kim@student.com',
                'courses' => 1,
                'certificates' => 0,
                'last_activity' => '1 week ago',
                'status' => 'Inactive'
            ]
        ];

        return view('admin.students', compact('students'));
    }

    public function enrollments()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $enrollments = [
            [
                'id' => 1,
                'student' => 'Alex Johnson',
                'course' => 'Web Development Fundamentals',
                'date' => '2023-05-15',
                'status' => 'Completed',
                'progress' => 100
            ],
            [
                'id' => 2,
                'student' => 'Sarah Williams',
                'course' => 'Data Science Essentials',
                'date' => '2023-05-10',
                'status' => 'In Progress',
                'progress' => 65
            ],
            [
                'id' => 3,
                'student' => 'Michael Chen',
                'course' => 'Digital Marketing Mastery',
                'date' => '2023-05-05',
                'status' => 'In Progress',
                'progress' => 30
            ],
            [
                'id' => 4,
                'student' => 'Emily Taylor',
                'course' => 'Python for Beginners',
                'date' => '2023-04-28',
                'status' => 'Completed',
                'progress' => 100
            ],
            [
                'id' => 5,
                'student' => 'David Kim',
                'course' => 'Advanced Excel Techniques',
                'date' => '2023-04-20',
                'status' => 'Dropped',
                'progress' => 25
            ]
        ];

        return view('admin.enrollments', compact('enrollments'));
    }

    public function certificates()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $certificates = [
            [
                'id' => 1,
                'student' => 'Alex Johnson',
                'course' => 'Web Development Fundamentals',
                'date' => '2023-06-01',
                'status' => 'Issued'
            ],
            [
                'id' => 2,
                'student' => 'Sarah Williams',
                'course' => 'Data Science Essentials',
                'date' => '2023-05-28',
                'status' => 'Issued'
            ],
            [
                'id' => 3,
                'student' => 'Michael Chen',
                'course' => 'Digital Marketing Mastery',
                'date' => '2023-05-20',
                'status' => 'Pending'
            ],
            [
                'id' => 4,
                'student' => 'Emily Taylor',
                'course' => 'Python for Beginners',
                'date' => '2023-05-15',
                'status' => 'Issued'
            ],
            [
                'id' => 5,
                'student' => 'David Kim',
                'course' => 'Advanced Excel Techniques',
                'date' => '2023-05-10',
                'status' => 'Revoked'
            ]
        ];

        return view('admin.certificates', compact('certificates'));
    }

    public function settings()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $settings = [
            'platform_name' => 'Learning Platform',
            'platform_email' => 'support@learning.com',
            'certificate_template' => 'default',
            'course_approval' => 'manual',
            'instructor_verification' => 'required',
            'max_course_duration' => '12 months',
            'certificate_expiry' => 'Never'
        ];

        return view('admin.settings', compact('settings'));
    }
}