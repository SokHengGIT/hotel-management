<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <div>
        <label for="room_number" class="block text-sm font-medium text-slate-700 mb-1">
            Room Number <span class="text-rose-500">*</span>
        </label>
        <input id="room_number" type="text" name="room_number"
               value="{{ old('room_number', $room->room_number ?? '') }}"
               placeholder="e.g., 304 or G-01"
               required
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
        @error('room_number')
            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="floor" class="block text-sm font-medium text-slate-700 mb-1">
            Floor <span class="text-rose-500">*</span>
        </label>
        <input id="floor" type="number" min="1" max="200" name="floor"
               value="{{ old('floor', $room->floor ?? 1) }}"
               required
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
        @error('floor')
            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="room_name" class="block text-sm font-medium text-slate-700 mb-1">
            Room Name / Label <span class="text-rose-500">*</span>
        </label>
        <input id="room_name" type="text" name="room_name"
               value="{{ old('room_name', $room->room_name ?? '') }}"
               placeholder="e.g., River Twin 304"
               required
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
        @error('room_name')
            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="room_type_id" class="block text-sm font-medium text-slate-700 mb-1">
            Room Type (Category) <span class="text-rose-500">*</span>
        </label>
        <select id="room_type_id" name="room_type_id" required
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
            <option value="">-- Select Room Type --</option>
            @foreach ($roomTypes as $type)
                <option value="{{ $type->id }}"
                    @selected((string) old('room_type_id', $room->room_type_id ?? '') === (string) $type->id)>
                    {{ $type->name }} (${{ number_format($type->price_per_night, 2) }}/night)
                </option>
            @endforeach
        </select>
        @error('room_type_id')
            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="status" class="block text-sm font-medium text-slate-700 mb-1">
            Status <span class="text-rose-500">*</span>
        </label>
        @php
            $currentStatus = old('status', $room->status ?? 'available');
        @endphp
        <select id="status" name="status" required
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">
            <option value="available" @selected($currentStatus === 'available')>Available</option>
            <option value="occupied" @selected($currentStatus === 'occupied')>Occupied</option>
            <option value="maintenance" @selected($currentStatus === 'maintenance')>Maintenance</option>
        </select>
        @error('status')
            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="notes" class="block text-sm font-medium text-slate-700 mb-1">
            Housekeeping & Maintenance Notes
        </label>
        <textarea id="notes" name="notes" rows="3"
                  placeholder="Optional notes about requests, inspections, or amenities..."
                  class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none">{{ old('notes', $room->notes ?? '') }}</textarea>
        @error('notes')
            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>