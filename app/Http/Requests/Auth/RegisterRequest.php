<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $raw = trim((string) ($this->input('email_or_phone') ?? $this->input('email') ?? $this->input('phone')));
        $isEmail = filter_var($raw, FILTER_VALIDATE_EMAIL) !== false;

        $email = $this->filled('email')
            ? strtolower(trim((string) $this->input('email')))
            : ($isEmail ? strtolower($raw) : null);

        $phone = $this->filled('phone')
            ? trim((string) $this->input('phone'))
            : (! $isEmail && $raw !== '' ? $raw : null);

        $this->merge([
            'name' => trim((string) $this->input('name')),
            'email_or_phone' => $raw,
            'email' => $email,
            'phone' => $phone,
            'farm_name' => $this->filled('farm_name') ? trim((string) $this->input('farm_name')) : null,
            'district' => $this->filled('district') ? trim((string) $this->input('district')) : null,
            'village' => $this->filled('village') ? trim((string) $this->input('village')) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email_or_phone' => ['required_without_all:email,phone', 'string'],
            'email' => [
                'nullable',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class),
                'required_without:phone',
            ],
            'phone' => [
                'nullable',
                'string',
                'max:25',
                Rule::unique(User::class),
                'required_without:email',
            ],
            'farm_name' => ['nullable', 'string', 'max:255'],
            'district' => ['nullable', 'string', Rule::in(config('tulime.districts', []))],
            'village' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email_or_phone.required_without_all' => 'Please provide an email address or phone number.',
            'email.required_without' => 'Please provide a valid email address or phone number.',
            'phone.required_without' => 'Please provide a valid email address or phone number.',
        ];
    }

    public function resolvedEmail(): ?string
    {
        return $this->input('email');
    }

    public function resolvedPhone(): ?string
    {
        return $this->input('phone');
    }
}
