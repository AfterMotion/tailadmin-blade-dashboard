@extends('layouts.app')

@section('page', 'ecommerce')
@section('title', 'eCommerce Dashboard')

@section('content')
    {{-- Page Header --}}
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="text-title-md2 font-semibold text-black dark:text-white">eCommerce Dashboard</h2>
        <nav>
            <ol class="flex items-center gap-2">
                <li><a class="font-medium" href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="font-medium text-brand-500">/ eCommerce</li>
            </ol>
        </nav>
    </div>

    {{-- Stats Row --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 md:gap-6">
        @foreach([
                    ['label' => 'Total Order', 'value' => '5,359', 'change' => '+0.43%', 'up' => true, 'color' => 'brand'],
                    ['label' => 'Total Revenue', 'value' => '$21,937', 'change' => '+4.35%', 'up' => true, 'color' => 'success'],
                    ['label' => 'Total Product', 'value' => '21,937', 'change' => '-0.95%', 'up' => false, 'color' => 'yellow'],
                    ['label' => 'Total Users', 'value' => '40,689', 'change' => '+8.5%', 'up' => true, 'color' => 'blue'],
                ] as $stat)
                <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                    <div cla
                    s       s="flex items-center justify-between">
                        <div>

                             <p class=
            "                       text-sm text-gray-500 dark:text-gray-400">{{ $stat['label'] }}</p>

                                                    <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white">{{ $stat['value'] }}</h3>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-{{ $stat['color'] }}-50 dark:bg-{{ $stat['color'] }}-900/20">
                            <svg class="text-{{ $stat['color'] }}-500 fill-current" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z" fill="currentColor"/>
                        </svg>
                        </div>
                  </div>        <div class="mt-3 flex items-center gap-1">
                        @if($stat['up'])
                            <span class="text-success-500 text-sm font-medium">{{ $stat['change'] }}</span>
                        @else
                            <span class="text-error-500 text-sm font-medium">{{ $stat['change'] }}</span>
                        @endif
                        <span class="text-sm text-gray-500 dark:text-gray-400">vs last month</span>
                    </div>
                </div>
        @endforeach
    </div>

    {{-- Chart Area --}}
    <div class="mt-4 grid grid-cols-12 gap-4 md:mt-6 md:gap-6 2xl:mt-7.5 2xl:gap-7.5">
        <div class="col-span-12 rounded-2xl border border-gray-200 bg-white px-5 pt-7.5 pb-5 dark:border-gray-800 dark:bg-white/[0.03] sm:px-7.5 xl:col-span-8">
            <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">

               <h4 class="text-xl font-semibold text-black dark:text-white">Revenue Overview</h4>
            </div>
            <div id="chartOne" class="h-[355px]"></div>
        </div>

        <div class="col-span-12 rounded-2xl border border-gray-200 bg-white px-5 pt-7.5 pb-5 dark:border-gray-800 dark:bg-white/[0.03] xl:col-span-4">
            <h4 class="mb-6 text-xl font-semibold text-black dark:text-white">Visitors Analytics</h4>
            <div id="chartTwo" class="h-[355px]"></div>
        </div>
    </div>


               {{-- Recent Orders --}}
    <div class="mt-4 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] md:mt-6">
        <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-800">
            <h4 class="text-lg font-semibold text-black dark:text-white">Recent Orders</h4>
            <a href="{{ route('ecommerce.invoices') }}" class="text-brand-500 hover:text-brand-600 text-sm font-medium">View All</a>
        </div>
        <div class="overflow-x-auto p-6">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">Order ID</th>
                        <th class="px-4 py-3">Product</th>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach([
                            ['#OD1711', 'Product Alpha', '12 Jan, 2024', 'Delivered', '$120.00', 'success'],
                            ['#OD1712', 'Product Beta', '11 Jan, 2024', 'Pending', '$250.00', 'yellow'],
                            ['#OD1713', 'Product Gamma', '10 Jan, 2024', 'Cancelled', '$180.00', 'error'],
                            ['#OD1714', 'Product Delta', '09 Jan, 2024', 'Processing', '$90.00', 'blue'],
                            ['#OD1715', 'Product Epsilon', '08 Jan, 2024', 'Delivered', '$310.00', 'success'],
                        ] as $order)
                        <tr class="border-b border-gray-100 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-white/5">
                            <td class="px-4 py-3 font-medium text-gray-800 dark:text-white">{{ $order[0] }}</td>
                            <td class="px-4 py-3">{{ $order[1] }}</td>
                            <td class="px-4 py-3">{{ $order[2] }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-{{ $order[5] }}-100 text-{{ $order[5] }}-800 dark:bg-{{ $order[5] }}-900/30 dark:text-{{ $order[5] }}-400">
                                    {{ $order[3] }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right font-medium text-gray-800 dark:text-white">{{ $order[4] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
