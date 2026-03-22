@extends('layouts.error')

@section('title', '404 Not Found')

@section('content')
    <div class="flex min-h-screen items-center justify-center bg-white dark:bg-gray-900">
        <div class="text-center px-6 py-20">
            <img class="mx-auto mb-8 max-w-sm dark:hidden" src="{{ asset('src/images/error/404.svg') }}" alt="404 Error"
                onerror="this.style.display='none'" />
            <h1 class="mb-4 text-8xl font-bold text-brand-500">404</h1>
            <h2 class="mb-4 text-3xl font-semibold text-gray-800 dark:text-white">Page Not Found</h2>
            <p class="mb-8 text-gray-500 dark:text-gray-400 max-w-md mx-auto">
                The page you are looking for doesn't exist or has been moved.
            </p>
            <a href="{{ route('dashboard') }}"
                class="bg-brand-500 hover:bg-brand-600 inline-flex items-center justify-center gap-2 rounded-lg px-6 py-3 text-sm font-medium text-white transition-colors">
                <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M9.70711 14.7071C9.31658 15.0976 8.68342 15.0976 8.29289 14.7071L4.29289 10.7071C3.90237 10.3166 3.90237 9.68342 4.29289 9.29289L8.29289 5.29289C8.68342 4.90237 9.31658 4.90237 9.70711 5.29289C10.0976 5.68342 10.0976 6.31658 9.70711 6.70711L7.41421 9H15C15.5523 9 16 9.44772 16 10C16 10.5523 15.5523 11 15 11H7.41421L9.70711 13.2929C10.0976 13.6834 10.0976 14.3166 9.70711 14.7071Z"
                        fill="currentColor" />
                </svg>
                Back to Dashboard
            </a>
        </div>
    </div>
@endsection