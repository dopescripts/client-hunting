<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Towns</h2>
            <a href="{{ route('towns.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">New Town</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('partials.alerts')
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4">
                    <form method="GET" action="{{ route('towns.index') }}" class="mb-4 flex flex-wrap gap-2">
                        <input type="text" name="search" placeholder="Search" value="{{ request('search') }}" class="border rounded px-2 py-1" />
                        <select name="status" class="border rounded px-2 py-1">
                            <option value="">-- All --</option>
                            <option value="completed" {{ request('status')=='completed' ? 'selected':'' }}>Completed</option>
                            <option value="pending" {{ request('status')=='pending' ? 'selected':'' }}>Pending</option>
                        </select>
                        <button type="submit" class="px-3 py-1 bg-gray-200 rounded">Filter</button>
                    </form>
                    <table class="w-full table-auto">
                        <thead>
                            <tr>
                                <th class="px-3 py-1 text-left">Name</th>
                                <th class="px-3 py-1">City</th>
                                <th class="px-3 py-1">Country</th>
                                <th class="px-3 py-1">Status</th>
                                <th class="px-3 py-1">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($towns as $town)
                            <tr>
                                <td class="px-3 py-1">{{ $town->name }}</td>
                                <td class="px-3 py-1">{{ $town->city->name }}</td>
                                <td class="px-3 py-1">{{ $town->city->country->name }}</td>
                                <td class="px-3 py-1 text-center">
                                    @if($town->is_completed)
                                        <span class="text-green-600">Completed</span>
                                    @else
                                        <span class="text-yellow-600">Pending</span>
                                    @endif
                                </td>
                                <td class="px-3 py-1 text-center space-x-1">
                                    <a href="{{ route('towns.edit', $town) }}" class="text-blue-500">Edit</a>
                                    <form action="{{ route('towns.destroy', $town) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500" onclick="return confirm('Delete?')">Delete</button>
                                    </form>
                                    <form action="{{ route('towns.toggle', $town) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-indigo-500">{{ $town->is_completed ? 'Unmark' : 'Complete' }}</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $towns->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>