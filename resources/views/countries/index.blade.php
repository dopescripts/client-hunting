<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Countries</h2>
            <a href="{{ route('countries.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">New Country</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('partials.alerts')
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4">
                    <form method="GET" action="{{ route('countries.index') }}" class="mb-4">
                        <input type="text" name="search" placeholder="Search" value="{{ request('search') }}" class="border rounded px-2 py-1" />
                        <button type="submit" class="ml-2 px-3 py-1 bg-gray-200 rounded">Go</button>
                    </form>
                    <table class="w-full table-auto">
                        <thead>
                            <tr>
                                <th class="px-3 py-1 text-left">Name</th>
                                <th class="px-3 py-1">Cities</th>
                                <th class="px-3 py-1">Status</th>
                                <th class="px-3 py-1">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($countries as $country)
                            <tr>
                                <td class="px-3 py-1">{{ $country->name }}</td>
                                <td class="px-3 py-1 text-center">{{ $country->cities_count }}</td>
                                <td class="px-3 py-1 text-center">
                                    @if($country->is_completed)
                                        <span class="text-green-600">Completed</span>
                                    @else
                                        <span class="text-yellow-600">Pending</span>
                                    @endif
                                </td>
                                <td class="px-3 py-1 text-center space-x-1">
                                    <a href="{{ route('countries.edit', $country) }}" class="text-blue-500">Edit</a>
                                    <form action="{{ route('countries.destroy', $country) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500" onclick="return confirm('Delete?')">Delete</button>
                                    </form>
                                    <form action="{{ route('countries.toggle', $country) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-indigo-500">{{ $country->is_completed ? 'Unmark' : 'Complete' }}</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $countries->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>