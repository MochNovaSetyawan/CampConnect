<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreParticipantRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $event = $this->route('event');

        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'email:rfc',
                'max:160',
                Rule::unique('participants', 'email')->where('event_id', $event?->getKey()),
            ],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+()\\-\\s]+$/'],
            'institution' => ['required', 'string', 'max:160'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Email ini sudah terdaftar pada acara yang dipilih.',
            'phone.regex' => 'Nomor HP hanya boleh berisi angka dan tanda telepon.',
        ];
    }
}
