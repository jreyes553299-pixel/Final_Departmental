

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Edit Equipment') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('equipment.update', $equipment->id) }}">
                        @csrf
                        @method('PUT')

                        {{-- Equipment Name --}}
                        <div class="mb-4">
                            <label for="equipment_name" class="block text-sm font-medium text-gray-700">Eq Name</label>
                            <input type="text" name="equipment_name" id="equipment_name" value="{{ old('equipment_name', $equipment->equipment_name) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            @error('equipment_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Category --}}
                        <div class="mb-4">
                            <label for="category" class="block text-sm font-medium text-gray-700">Category</label>
                            <input type="text" name="category" id="category" value="{{ old('category', $equipment->category) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            @error('category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Daily Rental Rate --}}
                        <div class="mb-4">
                            <label for="daily_rental_rate" class="block text-sm font-medium text-gray-700">Daily Rental Rate</label>
                            <input type="number" name="daily_rental_rate" id="daily_rental_rate" value="{{ old('daily_rental_rate', $equipment->daily_rental_rate) }}" min="0" step="0.01" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            @error('daily_rental_rate') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        {{-- Description --}}
                        <div class="mb-4">
                            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" id="description" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description', $equipment->description) }}</textarea>
                            @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Status --}}
                        <div class="mb-4">
                            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                            <select name="status" id="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                <option value="In Maintenance" {{ old('status', $equipment->status ?? null) == 'In Maintenance' ? 'selected' : '' }}
                                >In Maintenance</option>
                                <option value="Scheduled for Maintenance" {{ old('status', $equipment->status ?? null) == 'Scheduled for Maintenance' ? 'selected' : '' }}>Scheduled for Maintenance</option>
                                <option value="Ready For Hire" {{ old('status', $equipment->status ?? null) == 'Ready For Hire' ? 'selected' : '' }}>Ready For Hire</option>
                            </select>
                            @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Buttons --}}
                        <div class="flex items-center gap-4 mt-6">
                            <x-primary-button>
                                {{ __('Update Equipment') }}
                            </x-primary-button>
                            <a href="{{ route('equipment.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
