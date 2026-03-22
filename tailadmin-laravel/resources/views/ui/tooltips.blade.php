@extends('layouts.app')

@section('page', 'tooltips')
@section('title', 'Tooltips')

@section('content')

    <div class="overflow-y-visible">
        <div class="mx-auto max-w-(--breakpoint-2xl) p-4 pb-20 md:p-6 md:pb-6">
            <!-- Breadcrumb Start -->
            <div x-data="{ pageName: `Tooltips` }">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-6">
                    <h2 class="text-xl font-semibold text-gray-800 dark:text-white/90" x-text="pageName"></h2>
                    <nav>
                        <ol class="flex items-center gap-1.5">
                            <li>
                                <a class="inline-flex items-center gap-1.5 text-sm text-gray-500 dark:text-gray-400"
                                    href="index.html">
                                    Home
                                    <svg class="stroke-current" width="17" height="16" viewBox="0 0 17 16"
                                        fill="none" xmlns="http://www.w3.org/2000/svg">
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
                            Default Tooltip
                        </h3>
                    </div>
                    <div class="border-t border-gray-100 p-6 dark:border-gray-800">
                        <!-- Reusable Tooltip Component
            Usage:
            <button data-tooltip="Your tooltip text" data-tooltip-placement="top" data-tooltip-variant="default">
              Hover me
            </button>

            Attributes:
            - data-tooltip: The tooltip content (required)
            - data-tooltip-placement: top, right, bottom, left (optional, default: top)
            - data-tooltip-variant: default, dark (optional, default: default)
            -->

                        <!-- Example Usage -->
                        <div class="flex flex-wrap gap-4">
                            <!-- Default Tooltip - Top -->
                            <button data-tooltip="This is a tooltip" data-tooltip-placement="top"
                                class="bg-brand-500 shadow-theme-xs inline-flex rounded-lg px-4 py-3 text-sm font-medium text-white">
                                Default Tooltip
                            </button>
                        </div>

                        <!-- Tooltip functionality is now automatically initialized via index.js -->
                        <!-- To reinitialize tooltips after adding new elements dynamically, call: window.initTooltips() -->
                    </div>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                    <div class="px-6 py-5">
                        <h3 class="text-base font-medium text-gray-800 dark:text-white/90">
                            White and Dark Tooltip
                        </h3>
                    </div>
                    <div class="border-t border-gray-100 p-6 dark:border-gray-800">
                        <div class="flex items-center gap-10">
                            <!-- White -->
                            <button data-tooltip="This is a tooltip" data-tooltip-placement="top"
                                class="bg-brand-500 shadow-theme-xs inline-flex rounded-lg px-4 py-3 text-sm font-medium text-white">
                                White Tooltip
                            </button>
                            <!-- Dark -->
                            <button data-tooltip="This is a tooltip" data-tooltip-placement="top"
                                data-tooltip-variant="dark"
                                class="bg-brand-500 shadow-theme-xs inline-flex rounded-lg px-4 py-3 text-sm font-medium text-white">
                                Dark Tooltip Top
                            </button>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                    <div class="px-6 py-5">
                        <h3 class="text-base font-medium text-gray-800 dark:text-white/90">
                            Tooltip Placement
                        </h3>
                    </div>
                    <div class="border-t border-gray-100 p-6 dark:border-gray-800">
                        <div class="flex flex-col items-center gap-10 sm:flex-row">
                            <!-- Default Tooltip - Top -->
                            <button data-tooltip="This is a tooltip" data-tooltip-placement="top"
                                class="bg-brand-500 shadow-theme-xs inline-flex rounded-lg px-4 py-3 text-sm font-medium text-white">
                                Tooltip Top
                            </button>

                            <!-- Dark Variant - Right -->
                            <button data-tooltip="Dark variant tooltip" data-tooltip-placement="right"
                                class="bg-brand-500 shadow-theme-xs inline-flex rounded-lg px-4 py-3 text-sm font-medium text-white">
                                Tooltip Right
                            </button>

                            <!-- Bottom Placement -->
                            <button data-tooltip="Tooltip on bottom" data-tooltip-placement="bottom"
                                class="bg-brand-500 shadow-theme-xs inline-flex rounded-lg px-4 py-3 text-sm font-medium text-white">
                                Tooltip Bottom
                            </button>

                            <!-- Left Placement -->
                            <button data-tooltip="Tooltip on left side" data-tooltip-placement="left"
                                class="bg-brand-500 shadow-theme-xs inline-flex rounded-lg px-4 py-3 text-sm font-medium text-white">
                                Tooltip Left
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
