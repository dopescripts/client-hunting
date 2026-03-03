<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Cities</h2>
            <a href="{{ route('cities.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">New City</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('partials.alerts')
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4">
                    <form method="GET" action="{{ route('cities.index') }}" class="mb-4 flex flex-wrap gap-2">
                        <input type="text" name="search" placeholder="Search" value="{{ request('search') }}" class="border rounded px-2 py-1" />
                        <select name="country_id" class="border rounded px-2 py-1">
                            <option value="">-- All Countries --</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}" {{ request('country_id') == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="px-3 py-1 bg-gray-200 rounded">Filter</button>
                    </form>
                    <table class="w-full table-auto">
                        <thead>
                            <tr>
                                <th class="px-3 py-1 text-left">Name</th>
                                <th class="px-3 py-1">Country</th>
                                <th class="px-3 py-1">Towns</th>
                                <th class="px-3 py-1">Status</th>
                                <th class="px-3 py-1">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cities as $city)
                            <tr>
                                <td class="px-3 py-1">{{ $city->name }}</td>
                                <td class="px-3 py-1">{{ $city->country->name }}</td>
                                <td class="px-3 py-1 text-center">{{ $city->towns_count ?? $city->towns()->count() }}</td>
                                <td class="px-3 py-1 text-center">
                                    @if($city->is_completed)
                                        <span class="text-green-600">Completed</span>
                                    @else
                                        <span class="text-yellow-600">Pending</span>
                                    @endif
                                </td>
                                <td class="px-3 py-1 text-center space-x-1">
                                    <a href="{{ route('cities.edit', $city) }}" class="text-blue-500">Edit</a>
                                    <form action="{{ route('cities.destroy', $city) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500" onclick="return confirm('Delete?')">Delete</button>
                                    </form>
                                    <form action="{{ route('cities.toggle', $city) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-indigo-500">{{ $city->is_completed ? 'Unmark' : 'Complete' }}</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $cities->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>