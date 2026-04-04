@extends('layouts.app')

@section('page', 'images')
@section('title', 'Images')

@section('content')

    <div class="mx-auto max-w-(--breakpoint-2xl) p-4 pb-20 md:p-6 md:pb-6">
        <!-- Breadcrumb Start -->
        <div x-data="{ pageName: `Images` }">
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
                        Responsive image
                    </h3>
                </div>
                <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
                    <div class="relative">
                        <div id="pane" class="overflow-hidden">
                            <img src="{{ asset('src/images/grid-image/image-01.png') }}" alt="Cover"
                                class="w-full border border-gray-200 rounded-xl dark:border-gray-800" />
                        </div>
                        <div id="ghostpane" class="absolute top-0 left-0 duration-300 ease-in-out"></div>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="px-6 py-5">
                    <h3 class="text-base font-medium text-gray-800 dark:text-white/90">
                        Image in 2 Grid
                    </h3>
                </div>
                <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <img src="{{ asset('src/images/grid-image/image-02.png') }}" alt="image grid"
                                class="rounded-xl border border-gray-200 dark:border-gray-800" />
                        </div>

                        <div>
                            <img src="{{ asset('src/images/grid-image/image-03.png') }}" alt="image grid"
                                class="rounded-xl border border-gray-200 dark:border-gray-800" />
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="px-6 py-5">
                    <h3 class="text-base font-medium text-gray-800 dark:text-white/90">
                        Image in 3 Grid
                    </h3>
                </div>
                <div class="border-t border-gray-100 p-4 sm:p-6 dark:border-gray-800">
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
                        <div>
                            <img src="{{ asset('src/images/grid-image/image-04.png') }}" alt="image grid"
                                class="rounded-xl border border-gray-200 dark:border-gray-800" />
                        </div>

                        <div>
                            <img src="{{ asset('src/images/grid-image/image-05.png') }}" alt="image grid"
                                class="rounded-xl border border-gray-200 dark:border-gray-800" />
                        </div>

                        <div>
                            <img src="{{ asset('src/images/grid-image/image-06.png') }}" alt="image grid"
                                class="rounded-xl border border-gray-200 dark:border-gray-800" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
