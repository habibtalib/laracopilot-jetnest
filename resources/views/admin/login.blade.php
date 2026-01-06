@extends('layouts.app')

@section('title', 'Admin Login')

@section('content')
    <section class="py-16 bg-secondary-50">
        <div class="container mx-auto px-4">
            <div class="max-w-md mx-auto bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-primary-600 to-primary-800 text-white p-6 text-center">
                    <h2 class="text-2xl font-bold">Admin Login</h2>
                    <p class="text-primary-100">Access the Learning Platform administration panel</p>
                </div>

                <div class="p-8">
                    @if($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.login.post') }}">
                        @csrf

                        <div class="mb-6">
                            <label for="email" class="block text-secondary-700 font-medium mb-2">Email Address</label>
                            <input type="email" id="email" name="email" class="w-full px-4 py-3 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-colors duration-200" required>
                        </div>

                        <div class="mb-6">
                            <label for="password" class="block text-secondary-700 font-medium mb-2">Password</label>
                            <input type="password" id="password" name="password" class="w-full px-4 py-3 border border-secondary-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-colors duration-200" required>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-8 py-3 rounded-lg font-medium transition-colors duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-1 w-full">Login</button>
                        </div>
                    </form>

                    <div class="mt-8 border-t border-secondary-200 pt-6">
                        <h3 class="text-lg font-medium text-secondary-800 mb-4">Available Admin Credentials:</h3>
                        <div class="space-y-4">
                            @foreach($credentials as $email => $data)
                                <div class="bg-secondary-50 p-4 rounded-lg">
                                    <p class="font-medium text-secondary-800">Email: <span class="text-primary-600">{{ $email }}</span></p>
                                    <p class="font-medium text-secondary-800">Password: <span class="text-primary-600">{{ $data['password'] }}</span></p>
                                    <p class="text-sm text-secondary-600">Role: {{ $data['role'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection