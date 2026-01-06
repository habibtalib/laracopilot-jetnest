@extends('layouts.app')

@section('title', 'About Us - Learning Platform')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-primary-600 to-primary-800 text-white py-20 md:py-32">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-6 animate-fade-in">About Learning Platform</h1>
                <p class="text-xl md:text-2xl mb-8 animate-fade-in animation-delay-200">Empowering learners worldwide through innovative education technology.</p>
            </div>
        </div>
    </section>

    <!-- Our Story -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center mb-12">
                <h2 class="text-3xl font-bold text-secondary-800 mb-4">Our Story</h2>
                <p class="text-secondary-600">Founded in 2010, Learning Platform has been at the forefront of online education innovation, helping millions of learners worldwide achieve their professional goals.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div>
                    <img src="https://image.pollinations.ai/prompt/modern%20education%20technology%20team%20collaboration%20professional%20office%20workspace/800/600" alt="Our Team" class="rounded-xl shadow-lg">
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-secondary-800 mb-4">Our Mission</h3>
                    <p class="text-secondary-600 mb-6">To provide accessible, high-quality education that empowers individuals to reach their full potential through innovative learning solutions.</p>

                    <h3 class="text-2xl font-bold text-secondary-800 mb-4">Our Vision</h3>
                    <p class="text-secondary-600 mb-6">To be the leading global platform for lifelong learning, connecting learners with the knowledge and skills they need to succeed in a rapidly changing world.</p>

                    <h3 class="text-2xl font-bold text-secondary-800 mb-4">Our Values</h3>
                    <ul class="space-y-3 text-secondary-600">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-primary-600 mt-1 mr-2"></i>
                            <span>Accessibility: Making education available to everyone, everywhere.</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-primary-600 mt-1 mr-2"></i>
                            <span>Excellence: Delivering the highest quality educational content.</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-primary-600 mt-1 mr-2"></i>
                            <span>Innovation: Continuously improving our platform with cutting-edge technology.</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-primary-600 mt-1 mr-2"></i>
                            <span>Community: Building a supportive learning environment for all users.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Team -->
    <section class="py-16 bg-secondary-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-secondary-800 mb-4">Meet Our Team</h2>
                <p class="text-secondary-600 max-w-2xl mx-auto">Our dedicated team of professionals is committed to providing the best learning experience for our students.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($teamMembers as $member)
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                        <div class="relative">
                            <img src="{{ $member['image'] }}" alt="{{ $member['name'] }}" class="w-full h-64 object-cover">
                            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-6">
                                <h3 class="text-xl font-bold text-white">{{ $member['name'] }}</h3>
                                <p class="text-primary-300">{{ $member['role'] }}</p>
                            </div>
                        </div>
                        <div class="p-6">
                            <p class="text-secondary-600">{{ $member['bio'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Our Impact -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-secondary-800 mb-4">Our Impact</h2>
                <p class="text-secondary-600 max-w-2xl mx-auto">Since our founding, we've helped thousands of students achieve their career goals.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-5xl font-bold text-primary-600 mb-2">10,000+</div>
                    <p class="text-secondary-600">Students Enrolled</p>
                </div>

                <div>
                    <div class="text-5xl font-bold text-primary-600 mb-2">500+</div>
                    <p class="text-secondary-600">Courses Available</p>
                </div>

                <div>
                    <div class="text-5xl font-bold text-primary-600 mb-2">200+</div>
                    <p class="text-secondary-600">Certificates Issued</p>
                </div>

                <div>
                    <div class="text-5xl font-bold text-primary-600 mb-2">100+</div>
                    <p class="text-secondary-600">Instructors</p>
                </div>
            </div>

            <div class="mt-12">
                <div class="bg-secondary-100 rounded-xl p-8 max-w-4xl mx-auto">
                    <h3 class="text-2xl font-bold text-secondary-800 mb-4 text-center">Our Commitment to You</h3>
                    <p class="text-secondary-600 mb-6">At Learning Platform, we're committed to providing you with the highest quality education and support. Our team of experts is dedicated to helping you succeed in your learning journey.</p>
                    <p class="text-secondary-600">We believe in the power of education to transform lives and are passionate about making high-quality learning accessible to everyone, everywhere.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Join Our Team -->
    <section class="py-16 bg-gradient-to-r from-secondary-900 to-secondary-800 text-white">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center">
                <h2 class="text-3xl font-bold mb-6">Join Our Team</h2>
                <p class="text-xl mb-8">We're always looking for talented individuals to join our mission of transforming education.</p>
                <a href="#" onclick="alert('Coming Soon!')" class="inline-block bg-primary-600 hover:bg-primary-700 text-white px-8 py-3 rounded-lg font-medium transition-colors duration-200">View Open Positions</a>
            </div>
        </div>
    </section>
@endsection