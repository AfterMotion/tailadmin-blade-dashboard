@extends('layouts.app')

@section('page', 'pieChart')
@section('title', 'Pie Chart')

@section('content')

    <div class="mx-auto max-w-(--breakpoint-2xl) p-4 pb-20 md:p-6 md:pb-6">
        <!-- Breadcrumb Start -->
        <div x-data="{ pageName: `Pie Chart` }">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-6">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-white/90" x-text="pageName"></h2>
                <nav>
                    <ol class="flex items-center gap-1.5">
                        <li>
                            <a class="inline-flex items-center gap-1.5 text-sm text-gray-500 dark:text-gray-400"
                                href="index.html">
                                Home
                                <svg class="stroke-current" width="17" height="16" viewBox="0 0 17 16" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M6.0765 12.667L10.2432 8.50033L6.0765 4.33366" stroke=""
                                        stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        </li>
                        <li class="text-sm text-gray-800 dark:text-white/90" x-text="pageName"></li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- Breadcrumb End -->

        <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="px-6 py-5">
                    <h3 class="text-base font-medium text-gray-800 dark:text-white/90">
                        Donut Pie Chart
                    </h3>
                </div>
                <div class="border-t border-gray-100 p-6 dark:border-gray-800">
                    <!-- ====== Pie Chart One Start -->
                    <div class="flex justify-center">
                        <div id="chartSeven" class="chartDarkStyle"></div>
                    </div>
                    <!-- ====== Pie Chart One End -->
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="px-6 py-5">
                    <h3 class="text-base font-medium text-gray-800 dark:text-white/90">
                        Donut Pie Chart
                    </h3>
                </div>
                <div class="border-t border-gray-100 p-6 dark:border-gray-800">
                    <!-- ====== Pie Chart Two Start -->
                    <div class="flex justify-center">
                        <div id="chartSixteen" class="chartDarkStyle"></div>
                    </div>
                    <!-- ====== Pie Chart Two End -->
                </div>
            </div>
        </div>
    </div>
@endsection
