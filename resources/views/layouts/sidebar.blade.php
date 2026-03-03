<nav class="bg-white border-r border-gray-200 w-64 min-h-screen">
    <div class="p-4 font-bold text-lg">
        {{ config('app.name', 'Tracker') }}
    </div>
    <ul class="space-y-2">
        <li><a href="{{ route('dashboard') }}" class="block px-4 py-2 hover:bg-gray-100">Dashboard</a></li>
        <li><a href="{{ route('countries.index') }}" class="block px-4 py-2 hover:bg-gray-100">Countries</a></li>
        <li><a href="{{ route('cities.index') }}" class="block px-4 py-2 hover:bg-gray-100">Cities</a></li>
        <li><a href="{{ route('towns.index') }}" class="block px-4 py-2 hover:bg-gray-100">Towns</a></li>
    </ul>
</nav>