<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <div class="sm:col-span-2">
        <label for="name" class="block text-sm font-medium text-slate-700 mb-1">
            Category Name <span class="text-rose-500">*</span>
        </label>
        <input id="name" type="text" name="name"
               value="{{ old('name', $roomType->name ?? '') }}"
               placeholder="e.g., Deluxe Ocean View"
               required
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
        @error('name')
            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="price_per_night" class="block text-sm font-medium text-slate-700 mb-1">
            Price Per Night (USD) <span class="text-rose-500">*</span>
        </label>
        <input id="price_per_night" type="number" step="0.01" min="1" name="price_per_night"
               value="{{ old('price_per_night', $roomType->price_per_night ?? '') }}"
               placeholder="95.00"
               required
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
        @error('price_per_night')
            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="max_guests" class="block text-sm font-medium text-slate-700 mb-1">
            Max Guests <span class="text-rose-500">*</span>
        </label>
        <input id="max_guests" type="number" min="1" max="20" name="max_guests"
               value="{{ old('max_guests', $roomType->max_guests ?? 2) }}"
               required
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
        @error('max_guests')
            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="bed_type" class="block text-sm font-medium text-slate-700 mb-1">
            Bed Configuration <span class="text-rose-500">*</span>
        </label>
        <input id="bed_type" type="text" name="bed_type"
               value="{{ old('bed_type', $roomType->bed_type ?? '') }}"
               placeholder="e.g., Single, Queen, Twin, King, 2 Kings"
               required
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
        @error('bed_type')
            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="description" class="block text-sm font-medium text-slate-700 mb-1">
            Description & Amenities
        </label>
        <textarea id="description" name="description" rows="4"
                  placeholder="Describe views, amenities, and room highlights..."
                  class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">{{ old('description', $roomType->description ?? '') }}</textarea>
        @error('description')
            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>