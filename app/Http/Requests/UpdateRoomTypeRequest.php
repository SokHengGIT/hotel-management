<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRoomTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('room_types', 'name')->ignore($this->route('room_type')),
            ],
            'price_per_night' => ['required', 'numeric', 'min:1', 'max:99999.99'],
            'max_guests' => ['required', 'integer', 'min:1', 'max:20'],
            'bed_type' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
