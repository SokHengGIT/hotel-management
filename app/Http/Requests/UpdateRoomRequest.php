<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'room_type_id' => ['required', 'integer', 'exists:room_types,id'],
            'room_number'  => [
                'required', 
                'string', 
                'max:20', 
                Rule::unique('rooms', 'room_number')->ignore($this->route('room'))],
            'room_name'    => ['required', 'string', 'max:100'],
            'floor'        => ['required', 'integer', 'min:1', 'max:200'],
            'status'       => ['required', Rule::in(['available', 'occupied', 'maintenance'])],
            'notes'        => ['nullable', 'string', 'max:1000'],
        ];
    }
}
