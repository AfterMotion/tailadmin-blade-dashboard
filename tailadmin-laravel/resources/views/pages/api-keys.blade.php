@extends('layouts.app')

@section('page', 'apiKeys')
@section('title', 'API Keys')

@section('content')
<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <h2 class="text-title-md2 font-semibold text-black dark:text-white">API Keys</h2>
    <nav><ol class="flex items-center gap-2"><li><a class="font-medium" href="{{ route('dashboard') }}">Dashboard</a></li><li class="font-medium text-brand-500">/ API Keys</li></ol></nav>
</div>
<div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
    <p class="text-gray-500 dark:text-gray-400">This is the <strong>API Keys</strong> page. Build your content here.</p>
</div>
@endsection