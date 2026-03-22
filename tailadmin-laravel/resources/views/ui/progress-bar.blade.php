@extends('layouts.app')

@section('page', 'progress')
@section('title', 'Progress Bar')

@section('content')

    <div class="mx-auto max-w-(--breakpoint-2xl) p-4 pb-20 md:p-6 md:pb-6">
        <!-- Breadcrumb Start -->
        <div x-data="{ pageName: `Progress` }">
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

        <div class="space-y-5 sm:space-y-6">
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="px-6 py-5">
                    <h3 class="text-base font-medium text-gray-800 dark:text-white/90">
                        Default Progress Bar
                    </h3>
                </div>
                <div class="border-t border-gray-100 p-6 dark:border-gray-800">
                    <div class="space-y-5 sm:max-w-[320px] w-full">
                        <div class="relative w-full h-2 rounded-sm bg-gray-200 dark:bg-gray-800">
                            <div class="absolute left-0 w-[55%] h-full bg-brand-500 rounded-sm"></div>
                        </div>

                        <div class="relative w-full h-2 rounded-sm bg-gray-200 dark:bg-gray-800">
                            <div class="absolute left-0 w-[85%] h-full bg-brand-500 rounded-sm"></div>
                        </div>

                        <div class="relative w-full h-2 rounded-sm bg-gray-200 dark:bg-gray-800">
                            <div class="absolute left-0 w-[35%] h-full bg-brand-500 rounded-sm"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="px-6 py-5">
                    <h3 class="text-base font-medium text-gray-800 dark:text-white/90">
                        Progress Bar In Multiple Sizes
                    </h3>
                </div>
                <div class="border-t border-gray-100 p-6 dark:border-gray-800">
                    <div class="space-y-4 sm:max-w-[320px] w-full">
                        <div class="relative w-full h-2 rounded-full bg-gray-200 dark:bg-gray-800">
                            <div class="absolute left-0 w-[55%] h-full bg-brand-500 rounded-full"></div>
                        </div>

                        <div class="relative w-full h-3 rounded-full bg-gray-200 dark:bg-gray-800">
                            <div class="absolute left-0 w-[55%] h-full bg-brand-500 rounded-full"></div>
                        </div>

                        <div class="relative w-full h-4 rounded-full bg-gray-200 dark:bg-gray-800">
                            <div class="absolute left-0 w-[55%] h-full bg-brand-500 rounded-full"></div>
                        </div>

                        <div class="relative w-full h-5 rounded-full bg-gray-200 dark:bg-gray-800">
                            <div class="absolute left-0 w-[55%] h-full bg-brand-500 rounded-full"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="px-6 py-5">
                    <h3 class="text-base font-medium text-gray-800 dark:text-white/90">
                        Progress Bar with Outside Label
                    </h3>
                </div>
                <div class="border-t border-gray-100 p-6 dark:border-gray-800">
                    <div class="space-y-5">
                        <div class="flex items-center gap-3">
                            <div class="sm:max-w-[281px] relative w-full h-2 rounded-sm bg-gray-200 dark:bg-gray-800">
                                <div class="absolute left-0 w-[40%] h-full bg-brand-500 rounded-sm"></div>
                            </div>

                            <span class="text-sm font-medium text-gray-700 dark:text-gray-400">
                                40%
                            </span>
                        </div>


                        <div class="flex items-center gap-3">
                            <div class="sm:max-w-[281px] relative w-full h-2 rounded-sm bg-gray-200 dark:bg-gray-800">
                                <div class="absolute left-0 w-[70%] h-full bg-brand-500 rounded-sm"></div>
                            </div>

                            <span class="text-sm font-medium text-gray-700 dark:text-gray-400">
                                70%
                            </span>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="sm:max-w-[281px] relative w-full h-2 rounded-sm bg-gray-200 dark:bg-gray-800">
                                <div class="absolute left-0 w-[30%] h-full bg-brand-500 rounded-sm"></div>
                            </div>

                            <span class="text-sm font-medium text-gray-700 dark:text-gray-400">
                                30%
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="px-6 py-5">
                    <h3 class="text-base font-medium text-gray-800 dark:text-white/90">
                        Progress Bar with Inside Label
                    </h3>
                </div>
                <div class="border-t border-gray-100 p-6 dark:border-gray-800">
                    <div class="space-y-5 sm:max-w-[320px] w-full">
                        <div class="relative w-full h-4 rounded-full bg-gray-200 dark:bg-gray-800">
                            <div
                                class="absolute left-0 w-[40%] h-full bg-brand-500 rounded-full flex items-center justify-center text-white font-medium text-[10px] leading-tight">
                                40%
                            </div>
                        </div>

                        <div class="relative w-full h-4 rounded-full bg-gray-200 dark:bg-gray-800">
                            <div
                                class="absolute left-0 w-[70%] h-full bg-brand-500 rounded-full flex items-center justify-center text-white font-medium text-[10px] leading-tight">
                                70%
                            </div>
                        </div>

                        <div class="relative w-full h-4 rounded-full bg-gray-200 dark:bg-gray-800">
                            <div
                                class="absolute left-0 w-[30%] h-full bg-brand-500 rounded-full flex items-center justify-center text-white font-medium text-[10px] leading-tight">
                                30%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
