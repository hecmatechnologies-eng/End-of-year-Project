<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'email' => $this->filled('email') ? strtolower(trim((string) $this->input('email'))) : null,
            'phone' => $this->filled('phone') ? trim((string) $this->input('phone')) : null,
            'farm_name' => $this->filled('farm_name') ? trim((string) $this->input('farm_name')) : null,
            'district' => $this->filled('district') ? trim((string) $this->input('district')) : null,
            'village' => $this->filled('village') ? trim((string) $this->input('village')) : null,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'nullable',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
                'required_without:phone',
            ],
            'phone' => [
                'nullable',
                'string',
                'max:25',
                Rule::unique(User::class)->ignore($this->user()->id),
                'required_without:email',
            ],
            'farm_name' => ['nullable', 'string', 'max:255'],
            'district' => ['nullable', 'string', Rule::in(config('tulime.districts', []))],
            'village' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.required_without' => 'Please provide at least an email address or a phone number.',
            'phone.required_without' => 'Please provide at least an email address or a phone number.',
        ];
    }
}
