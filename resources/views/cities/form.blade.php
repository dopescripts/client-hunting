@csrf

<div class="mb-4">
    <label for="country_id" class="block text-gray-700">Country</label>
    <select name="country_id" id="country_id" class="border rounded w-full px-2 py-1" required>
        <option value="">Select country</option>
        @foreach($countries as $country)
            <option value="{{ $country->id }}" {{ old('country_id', $city->country_id ?? '') == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
        @endforeach
    </select>
    @error('country_id')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
</div>

<div class="mb-4">
    <label for="name" class="block text-gray-700">Name</label>
    <input type="text" name="name" id="name" value="{{ old('name', $city->name ?? '') }}" class="border rounded w-full px-2 py-1" required>
    @error('name')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
</div>

<div class="mb-4">
    <label class="inline-flex items-center">
        <input type="checkbox" name="is_completed" value="1" {{ old('is_completed', $city->is_completed ?? false) ? 'checked' : '' }} class="form-checkbox">
        <span class="ml-2">Completed</span>
    </label>
    @error('is_completed')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
</div>