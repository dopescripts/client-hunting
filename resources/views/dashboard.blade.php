<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="space-y-6">
        {{-- summary cards --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white p-4 shadow rounded">
                <div class="text-sm text-gray-500">Countries</div>
                <div class="text-2xl font-bold">{{ $totalCountries }}</div>
            </div>
            <div class="bg-white p-4 shadow rounded">
                <div class="text-sm text-gray-500">Cities</div>
                <div class="text-2xl font-bold">{{ $totalCities }}</div>
            </div>
            <div class="bg-white p-4 shadow rounded">
                <div class="text-sm text-gray-500">Towns</div>
                <div class="text-2xl font-bold">{{ $totalTowns }}</div>
            </div>
            <div class="bg-white p-4 shadow rounded">
                <div class="text-sm text-gray-500">Completed Towns</div>
                <div class="text-2xl font-bold">{{ $completedTowns }}</div>
            </div>
        </div>

        <div class="bg-white p-4 shadow rounded">
            <div class="mb-2">Overall Progress</div>
            <div class="w-full bg-gray-200 rounded h-4">
                <div class="bg-green-500 h-4 rounded" style="width: {{ $completionPercentage }}%"></div>
            </div>
            <div class="text-right text-sm text-gray-600 mt-1">{{ $completionPercentage }}%</div>
        </div>

        {{-- country overview --}}
        <div class="bg-white p-4 shadow rounded">
            <h3 class="text-lg font-semibold mb-2">Country Overview</h3>
            <table class="w-full table-auto">
                <thead>
                    <tr>
                        <th class="px-3 py-1 text-left">Name</th>
                        <th class="px-3 py-1">Cities</th>
                        <th class="px-3 py-1">Completed</th>
                        <th class="px-3 py-1">Progress</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($countries as $c)
                    <tr>
                        <td class="px-3 py-1">{{ $c->name }}</td>
                        <td class="px-3 py-1 text-center">{{ $c->cities_count }}</td>
                        <td class="px-3 py-1 text-center">{{ $c->completed_cities_count }}</td>
                        <td class="px-3 py-1 text-center">
                            @php
                                $percent = $c->cities_count > 0 ? round($c->completed_cities_count / $c->cities_count * 100) : 0;
                            @endphp
                            {{ $percent }}%
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- next town --}}
        @if($nextTown)
        <div class="bg-white p-4 shadow rounded">
            <h3 class="font-semibold">Next Town to Process</h3>
            <p>
                <strong>{{ $nextTown->city->country->name }}</strong> /
                <strong>{{ $nextTown->city->name }}</strong> /
                <strong>{{ $nextTown->name }}</strong>
                <a href="{{ route('towns.edit', $nextTown) }}" class="ml-2 text-blue-500 underline">View</a>
            </p>
        </div>
        @endif
    </div>
</x-app-layout>
