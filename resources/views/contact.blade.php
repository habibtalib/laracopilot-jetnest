@extends('layouts.app')

@section('title', 'Contact Us - Learning Platform')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-primary-600 to-primary-800 text-white py-20 md:py-32">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-6 animate-fade-in">Contact Us</h1>
                <p class="text-xl md:text-2xl mb-8 animate-fade-in animation-delay-200">We'd love to hear from you. Get in touch with our team.</p>
            </div>
        </div>
    </section>

    <!-- Contact Information -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-secondary-50 p-8 rounded-xl text-center">
                    <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-map-marker-alt text-primary-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-secondary-800 mb-3">Our Address</h3>
                    <p class="text-secondary-600">123 Education Street<br>Knowledge City, LC 12345</p>
                </div>

                <div class="bg-secondary-50 p-8 rounded-xl text-center">
                    <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-phone text-primary-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-secondary-800 mb-3">Phone Number</h3>
                    <p class="text-secondary-600">(123) 456-7890</p>
                </div>

                <div class="bg-secondary-50 p-8 rounded-xl text-center">
                    <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-envelope text-primary-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-secondary-800 mb-3">Email Address</h3>
                    <p class="text-secondary-600">info@learning.com</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form -->
    <section class="py-16 bg-secondary-50">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-lg p-8">
                <h2 class="text-2xl font-bold text-secondary-800 mb-6 text-center">Send Us a Message</h2>

                <form>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="name" class="block text-secondary-700 font-medium mb-2">Your Name</label>
                            <input type="text" id="name" name="name" class="w-full px-4 py-3 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-colors duration-200" required>
                        </div>

                        <div>
                            <label for="email" class="block text-secondary-700 font-medium mb-2">Email Address</label>
                            <input type="email" id="email" name="email" class="w-full px-4 py-3 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-colors duration-200" required>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label for="subject" class="block text-secondary-700 font-medium mb-2">Subject</label>
                        <input type="text" id="subject" name="subject" class="w-full px-4 py-3 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-colors duration-200" required>
                    </div>

                    <div class="mb-6">
                        <label for="message" class="block text-secondary-700 font-medium mb-2">Your Message</label>
                        <textarea id="message" name="message" rows="5" class="w-full px-4 py-3 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-colors duration-200" required></textarea>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-8 py-3 rounded-lg font-medium transition-colors duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-1">Send Message</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Map -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="rounded-xl overflow-hidden shadow-lg">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.215322262653!2d-73.9878446845942!3d40.74844097932836!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c259a9b3117469%3A0xd134e199a405a163!2sEmpire%20State%20Building!5e0!3m2!1sen!2sus!4v1634567890123!5m2!1sen!2sus" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </section>
@endsection