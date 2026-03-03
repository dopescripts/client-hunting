@csrf

<div class="mb-4">
    <label for="city_id" class="block text-gray-700">City</label>
    <select name="city_id" id="city_id" class="border rounded w-full px-2 py-1" required>
        <option value="">Select city</option>
        @foreach($cities as $city)
            <option value="{{ $city->id }}" {{ old('city_id', isset($town) ? $town->city_id : '') == $city->id ? 'selected' : '' }}>
                {{ $city->country->name }} - {{ $city->name }}
            </option>
        @endforeach
    </select>
    @error('city_id')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
</div>

<div class="mb-4">
    <label for="name" class="block text-gray-700">Name</label>
    <input type="text" name="name" id="name" value="{{ old('name', isset($town) ? $town->name : '') }}" class="border rounded w-full px-2 py-1" required>
    @error('name')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
</div>

<div class="mb-4">
    <label class="inline-flex items-center">
        <input type="checkbox" name="is_completed" value="1" {{ old('is_completed', isset($town) ? $town->is_completed : false) ? 'checked' : '' }} class="form-checkbox">
        <span class="ml-2">Completed</span>
    </label>
    @error('is_completed')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
</div>

<div class="mb-4">
    <label for="businesses_contacted" class="block text-gray-700">Businesses Contacted</label>
    <input type="number" name="businesses_contacted" id="businesses_contacted" value="{{ old('businesses_contacted', isset($town) ? $town->businesses_contacted : '') }}" class="border rounded w-full px-2 py-1">
    @error('businesses_contacted')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
</div>

<div class="mb-4">
    <label for="completed_at" class="block text-gray-700">Completed At</label>
    <input type="datetime-local" name="completed_at" id="completed_at" value="{{ old('completed_at', isset($town) ? optional($town->completed_at)->format('Y-m-d\TH:i') : '') }}" class="border rounded w-full px-2 py-1">
    @error('completed_at')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
</div>

<div class="mb-4">
    <label for="notes" class="block text-gray-700">Notes</label>
    <textarea name="notes" id="notes" class="border rounded w-full px-2 py-1">{{ old('notes', isset($town) ? $town->notes : '') }}</textarea>
    @error('notes')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
</div>