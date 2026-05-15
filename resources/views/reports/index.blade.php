
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Medicine Reports') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Filter Section --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap gap-4 items-end">

                        {{-- Category Filter Dropdown --}}
                        <div>
                            <label for="category" class="block text-sm font-medium text-gray-700">Catalog</label>
                            <select name="category" id="category" class="mt-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">All Catalogs</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>{{ $category }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Status Filter Dropdown --}}
                        <div>
                            <label for="filter" class="block text-sm font-medium text-gray-700">Filter By</label>
                            <select name="filter" id="filter" class="mt-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="all" {{ request('filter') == 'all' ? 'selected' : '' }}>All Equipment</option>
                                <option value="available" {{ request('filter') == 'available' ? 'selected' : '' }}>Available</option>
                                <option value="in_maintenance" {{ request('filter') == 'in_maintenance' ? 'selected' : '' }}>In_Maintenance</option>
                                <option value="scheduled_for_maintenance" {{ request('filter') == 'scheduled_for_maintenance' ? 'selected' : '' }}>Scheduled_for_Maintenance</option>
                                <option value="ready_for_hire" {{ request('filter') == 'ready_for_hire' ? 'selected' : '' }}>Ready_for_Hire</option>
                            </select>
                        </div>

                        {{-- Filter Button --}}
                        <div>
                            <x-primary-button>
                                {{ __('Filter') }}
                            </x-primary-button>
                        </div>

                        {{-- Export Excel Button --}}
                        <div>
                            <a href="{{ route('reports.export', request()->query()) }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 transition ease-in-out duration-150">
                                Export Excel
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Report Table --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Equipment Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Daily Rate</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($reports as $report)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $report->equipment_name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $report->category }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">₱{{ number_format($report->daily_rental_rate, 2) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $report->description }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if($report->status == 'In Maintenance')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">{{ $report->status }}</span>
                                        @elseif($report->status == 'Scheduled for Maintenance')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">{{ $report->status }}</span>
                                        @else
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">{{ $report->status }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">No equipment found.</td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
