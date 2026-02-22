@extends('layouts.app')

@section('title', 'Dashboard - SSO Auth Server')

@section('content')
<div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <!-- Welcome Section -->
    <div class="bg-white shadow-xl rounded-2xl p-8 mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Welcome, {{ $user->name }}!</h1>
                <p class="mt-2 text-gray-600">You are logged in to the SSO Authentication Server.</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-500">Email: {{ $user->email }}</p>
                <p class="text-sm text-gray-500">Member since: {{ $user->created_at->format('M d, Y') }}</p>
            </div>
        </div>
    </div>

    <!-- SSO Info -->
    <div class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-2xl p-8 text-white mb-8">
        <h2 class="text-2xl font-bold mb-4">Single Sign-On Active</h2>
        <p class="mb-4">You are authenticated! Now you can access any connected application without logging in again.</p>
        <div class="flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
            </svg>
            <span>Your session is secure and encrypted</span>
        </div>
    </div>

    <!-- Connected Apps -->
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Connected Applications</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Ecommerce App -->
        <div class="bg-white shadow-lg rounded-2xl p-6 hover:shadow-xl transition border-2 border-transparent hover:border-purple-300">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-xl font-semibold text-gray-900">Ecommerce App</h3>
                    <p class="text-sm text-gray-500">Online Shopping Platform</p>
                </div>
            </div>
            <p class="text-gray-600 mb-4">Browse products, add to cart, and checkout seamlessly with your SSO account.</p>
            <a href="{{ config('sso.clients.ecommerce.redirect_uri', 'http://localhost:8001') }}" 
               target="_blank"
               class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                <span>Open Ecommerce</span>
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                </svg>
            </a>
        </div>

        <!-- Foodpanda App -->
        <div class="bg-white shadow-lg rounded-2xl p-6 hover:shadow-xl transition border-2 border-transparent hover:border-purple-300">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-pink-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-xl font-semibold text-gray-900">Foodpanda App</h3>
                    <p class="text-sm text-gray-500">Food Delivery Service</p>
                </div>
            </div>
            <p class="text-gray-600 mb-4">Order food from your favorite restaurants with instant delivery to your doorstep.</p>
            <a href="{{ config('sso.clients.foodpanda.redirect_uri', 'http://localhost:8002') }}" 
               target="_blank"
               class="inline-flex items-center px-4 py-2 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition">
                <span>Open Foodpanda</span>
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                </svg>
            </a>
        </div>
    </div>

    <!-- How SSO Works -->
    <div class="mt-12 bg-gray-50 rounded-2xl p-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">How SSO Works</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="w-16 h-16 mx-auto bg-purple-100 rounded-full flex items-center justify-center mb-4">
                    <span class="text-2xl font-bold text-purple-600">1</span>
                </div>
                <h3 class="font-semibold text-gray-900">Login Once</h3>
                <p class="text-sm text-gray-600 mt-2">Sign in to the Auth Server with your credentials</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 mx-auto bg-purple-100 rounded-full flex items-center justify-center mb-4">
                    <span class="text-2xl font-bold text-purple-600">2</span>
                </div>
                <h3 class="font-semibold text-gray-900">Token Generated</h3>
                <p class="text-sm text-gray-600 mt-2">A secure JWT token is created for each app</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 mx-auto bg-purple-100 rounded-full flex items-center justify-center mb-4">
                    <span class="text-2xl font-bold text-purple-600">3</span>
                </div>
                <h3 class="font-semibold text-gray-900">Access Everywhere</h3>
                <p class="text-sm text-gray-600 mt-2">All connected apps recognize your session</p>
            </div>
        </div>
    </div>
</div>
@endsection
