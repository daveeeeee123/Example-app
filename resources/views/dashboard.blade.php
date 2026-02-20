@extends('layouts.app')

@section('title', 'Dashboard - Laravel')

@section('content')
    <!-- Success Message -->
    @if(session('success'))
        <div class="mb-8 p-4 bg-green-500/10 border border-green-500/30 text-green-400 rounded-xl text-sm flex items-center">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    <!-- Welcome Banner -->
    <div class="glass rounded-3xl p-10 mb-10 overflow-hidden relative">
        <div class="relative z-10">
            <h2 class="text-4xl font-bold text-white mb-3">Welcome back, {{ explode(' ', Auth::user()->name)[0] }}!</h2>
            <p class="text-gray-400 max-w-xl">You've successfully authenticated and can now access your personalized workspace. All systems are operational.</p>
        </div>
        <!-- Decorative circle -->
        <div class="absolute -right-20 -top-20 w-80 h-80 bg-[#f53003]/10 rounded-full blur-3xl"></div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
        <div class="glass p-6 rounded-2xl">
            <p class="text-sm text-gray-500 mb-1">Account Status</p>
            <p class="text-2xl font-bold text-white">Active</p>
        </div>
        <div class="glass p-6 rounded-2xl">
            <p class="text-sm text-gray-500 mb-1">Last Login</p>
            <p class="text-2xl font-bold text-white">{{ date('M d, H:i') }}</p>
        </div>
    </div>

    <!-- Placeholder Content -->
    <div class="glass rounded-2xl overflow-hidden min-h-[300px] flex flex-col items-center justify-center p-12 text-center border-dashed border-gray-700">
        <div class="w-16 h-16 bg-gray-800/50 rounded-full flex items-center justify-center mb-6">
            <svg class="w-8 h-8 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        <h3 class="text-xl font-semibold text-white mb-2">Ready to expand?</h3>
        <p class="text-gray-500 max-w-xs mx-auto text-sm">This is your dashboard placeholder. Start adding widgets, data visualizations, or management tools here.</p>
    </div>
@endsection
