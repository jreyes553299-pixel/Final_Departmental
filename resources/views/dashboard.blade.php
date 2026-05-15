
<x-app-layout>
    {{-- Page Header --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard by Reyes') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Welcome Message --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold">Welcome, {{ Auth::user()->name }}!</h3>
                    <p class="text-gray-600 mt-1">Heres whats happening with your equipment today. 67</p>
                </div>
            </div>

                            </div>
                        </div>
                    </div>
                </div>
</x-app-layout>
