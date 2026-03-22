@extends('layouts.app')

@section('page', 'createInvoice')
@section('title', 'Create Invoice')

@section('content')
<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <h2 class="text-title-md2 font-semibold text-black dark:text-white">Create Invoice</h2>
    <nav><ol class="flex items-center gap-2"><li><a class="font-medium" href="{{ route('dashboard') }}">Dashboard</a></li><li class="font-medium text-brand-500">/ Create Invoice</li></ol></nav>
</div>
<div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
    <p class="text-gray-500 dark:text-gray-400">This is the <strong>Create Invoice</strong> page. Build your content here.</p>
</div>
@endsection