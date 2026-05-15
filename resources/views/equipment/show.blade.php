
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Equipment Details') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    {{-- Equipment Details --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Equipment Name</p>
                            <p class="text-lg text-gray-900">{{ $equipment->equipment_name }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Category</p>
                            <p class="text-lg text-gray-900">{{ $equipment->category }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Daily Rental Rate</p>
                            <p class="text-lg text-gray-900">₱{{ number_format($equipment->daily_rental_rate, 2) }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Maintenance Date</p>
                            <p class="text-lg text-gray-900">{{ $equipment->maintenance_date }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Status</p>
                            @if($equipment->status == 'In Maintenance')
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">{{ $equipment->status }}</span>
                            @elseif($equipment->status == 'Scheduled for Maintenance')
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">{{ $equipment->status }}</span>
                            @else
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">{{ $equipment->status }}</span>
                            @endif
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="mt-6 flex items-center gap-4">
                        <a href="{{ route('equipment.edit', $equipment->id) }}"
                            class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition ease-in-out duration-150">
                            Edit
                        </a>
                        <a href="{{ route('equipment.index') }}"
                            class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 transition ease-in-out duration-150">
                            Back to List
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
