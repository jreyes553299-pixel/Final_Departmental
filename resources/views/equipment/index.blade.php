

<x-app-layout>
    {{-- Page Header --}}
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Equipment') }}
            </h2>
            {{-- Add New Equipment Button --}}
            <a href="{{ route('equipment.create') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition ease-in-out duration-150">
                Add Equipment
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Equipment Table --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        {{-- Table Header --}}
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Equipment Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Daily Rental Rate</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>

                        {{-- Table Body --}}
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($equipment as $item)
                                <tr>
                                    {{-- Row Number --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $loop->iteration }}
                                    </td>

                                    {{-- Equipment Name --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $item->equipment_name }}
                                    </td>

                                    {{-- Category --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                     {{ $item->category }}
</td>

                                    {{-- Daily Rental Rate --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        ₱{{ number_format($item->daily_rental_rate, 2)  }}
                                    </td>

                                    {{-- Description --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $item->description }}
                                    </td>

                                    {{-- Status with Color Coding --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if($item->status == 'Available')
                                            <span
                                                class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                {{ $item->status }}
                                            </span>
                                        @elseif($item->status == 'Expired')
                                            <span
                                                class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                {{ $item->status }}
                                            </span>
                                        @else
                                            <span
                                                class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                {{ $item->status }}
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Action Buttons: View, Edit, Delete --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        {{-- View Button --}}
                                        <a href="{{ route('equipment.show', $item->id) }}"
                                            class="text-indigo-600 hover:text-indigo-900 mr-3">View</a>

                                        {{-- Edit Button --}}
                                        <a href="{{ route('equipment.edit', $item->id) }}"
                                            class="text-gray-600 hover:text-gray-900 mr-3">Edit</a>

                                        {{-- Delete Button (with confirmation) --}}
                                        <form action="{{ route('equipment.destroy', $item->id) }}" method="POST"
                                            class="inline"
                                            onsubmit="return confirm('Are you sure you want to delete this equipment?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-red-600 hover:text-red-900 bg-transparent border-none p-0 cursor-pointer">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty

                                <tr>
                                    <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                        No equipments found. Click "Add Equipment" to add six seven.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
