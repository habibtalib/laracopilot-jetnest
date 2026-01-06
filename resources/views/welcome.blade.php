@extends('layouts.app')

@section('title', 'Home - Learning Platform')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-primary-600 to-primary-800 text-white py-20 md:py-32">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-6 animate-fade-in">Unlock Your Potential with Our Online Courses</h1>
                <p class="text-xl md:text-2xl mb-8 animate-fade-in animation-delay-200">Learn from industry experts and achieve your professional goals from anywhere, anytime.</p>
                <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4 animate-fade-in animation-delay-400">
                    <a href="#" onclick="alert('Coming Soon!')" class="bg-white text-primary-800 hover:bg-gray-100 px-8 py-4 rounded-lg font-semibold transition-colors duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1">Browse Courses</a>
                    <a href="#" onclick="alert('Coming Soon!')" class="bg-transparent border-2 border-white text-white hover:bg-white/10 px-8 py-4 rounded-lg font-semibold transition-colors duration-200">Become an Instructor</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Courses -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-secondary-800 mb-4">Featured Courses</h2>
                <p class="text-secondary-600 max-w-2xl mx-auto">Explore our handpicked selection of courses designed to help you achieve your professional goals.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($featuredCourses as $course)
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-shadow duration-300 transform hover:-translate-y-2">
                        <div class="relative">
                            <img src="{{ $course['image'] }}" alt="{{ $course['title'] }}" class="w-full h-48 object-cover">
                            <div class="absolute top-0 right-0 bg-primary-600 text-white px-3 py-1.5 rounded-bl-lg text-sm font-medium">
                                ${{ number_format($course['price'], 2) }}
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-secondary-800 mb-2">{{ $course['title'] }}</h3>
                            <p class="text-secondary-600 mb-4">Instructor: {{ $course['instructor'] }}</p>
                            <div class="flex items-center mb-4">
                                <div class="flex items-center">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= floor($course['rating']))
                                            <i class="fas fa-star text-yellow-400"></i>
                                        @elseif ($i - 0.5 <= $course['rating'])
                                            <i class="fas fa-star-half-alt text-yellow-400"></i>
                                        @else
                                            <i class="far fa-star text-yellow-400"></i>
                                        @endif
                                    @endfor
                                </div>
                                <span class="ml-2 text-secondary-600">{{ $course['rating'] }}</span>
                            </div>
                            <a href="#" onclick="alert('Coming Soon!')" class="inline-block bg-primary-600 hover:bg-primary-700 text-white px-6 py-2 rounded-lg font-medium transition-colors duration-200">View Course</a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-12">
                <a href="#" onclick="alert('Coming Soon!')" class="inline-block bg-secondary-100 hover:bg-secondary-200 text-secondary-800 px-8 py-3 rounded-lg font-medium transition-colors duration-200">View All Courses</a>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="py-16 bg-secondary-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-secondary-800 mb-4">Why Choose Our Platform</h2>
                <p class="text-secondary-600 max-w-2xl mx-auto">Discover the benefits of learning with our comprehensive online education platform.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-lg transition-shadow duration-300">
                    <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mb-6 mx-auto">
                        <i class="fas fa-chalkboard-teacher text-primary-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-secondary-800 mb-3 text-center">Expert Instructors</h3>
                    <p class="text-secondary-600 text-center">Learn from industry professionals with real-world experience.</p>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-lg transition-shadow duration-300">
                    <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mb-6 mx-auto">
                        <i class="fas fa-certificate text-primary-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-secondary-800 mb-3 text-center">Certification</h3>
                    <p class="text-secondary-600 text-center">Earn recognized certificates to boost your career.</p>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-lg transition-shadow duration-300">
                    <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mb-6 mx-auto">
                        <i class="fas fa-clock text-primary-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-secondary-800 mb-3 text-center">Flexible Learning</h3>
                    <p class="text-secondary-600 text-center">Study at your own pace with lifetime access to courses.</p>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-lg transition-shadow duration-300">
                    <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mb-6 mx-auto">
                        <i class="fas fa-headset text-primary-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-secondary-800 mb-3 text-center">24/7 Support</h3>
                    <p class="text-secondary-600 text-center">Get help whenever you need it with our dedicated support team.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-16 bg-gradient-to-r from-secondary-900 to-secondary-800 text-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold mb-4">What Our Students Say</h2>
                <p class="text-secondary-200 max-w-2xl mx-auto">Hear from real learners who have transformed their careers with our platform.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                @foreach($testimonials as $testimonial)
                    <div class="bg-white/10 backdrop-blur-sm p-8 rounded-xl border border-white/20 hover:border-white/40 transition-all duration-300">
                        <div class="flex items-center mb-6">
                            <img src="{{ $testimonial['image'] }}" alt="{{ $testimonial['name'] }}" class="w-16 h-16 rounded-full object-cover border-2 border-primary-400">
                            <div class="ml-4">
                                <h3 class="font-bold text-lg">{{ $testimonial['name'] }}</h3>
                                <p class="text-secondary-300">{{ $testimonial['role'] }}</p>
                            </div>
                        </div>
                        <p class="text-secondary-100 italic">"{{ $testimonial['content'] }}"</p>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-12">
                <a href="#" onclick="alert('Coming Soon!')" class="inline-block bg-primary-600 hover:bg-primary-700 text-white px-8 py-3 rounded-lg font-medium transition-colors duration-200">Read More Testimonials</a>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center bg-gradient-to-r from-primary-600 to-primary-800 text-white rounded-xl p-10 shadow-xl">
                <h2 class="text-3xl font-bold mb-6">Ready to Start Your Learning Journey?</h2>
                <p class="text-xl mb-8">Join thousands of students who have transformed their careers with our courses.</p>
                <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                    <a href="#" onclick="alert('Coming Soon!')" class="bg-white text-primary-800 hover:bg-gray-100 px-8 py-4 rounded-lg font-semibold transition-colors duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1">Browse Courses</a>
                    <a href="#" onclick="alert('Coming Soon!')" class="bg-transparent border-2 border-white text-white hover:bg-white/10 px-8 py-4 rounded-lg font-semibold transition-colors duration-200">Become an Instructor</a>
                </div>
            </div>
        </div>
    </section>
@endsection