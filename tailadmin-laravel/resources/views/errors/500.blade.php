@extends('layouts.error')

@section('title', '500 Server Error')

@section('content')
    <div class="flex min-h-screen items-center justify-center bg-white dark:bg-gray-900">
        <div class="text-center px-6 py-20">
            <h1 class="mb-4 text-8xl font-bold text-red-500">500</h1>
            <h2 class="mb-4 text-3xl font-semibold text-gray-800 dark:text-white">Server Error</h2>
            <p class="mb-8 text-gray-500 dark:text-gray-400 max-w-md mx-auto">
                Something went wrong on our end. Please try again later.
            </p>
            <a href="{{ route('dashboard') }}"
                class="bg-brand-500 hover:bg-brand-600 inline-flex items-center gap-2 rounded-lg px-6 py-3 text-sm font-medium text-white transition-colors">
                Back to Dashboard
            </a>
        </div>
    </div>
@endsection