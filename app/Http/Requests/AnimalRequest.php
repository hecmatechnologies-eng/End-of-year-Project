<?php

namespace App\Http\Requests;

use App\Enums\AnimalSex;
use App\Enums\AnimalStatus;
use App\Enums\Species;
use App\Models\Animal;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AnimalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalise the tag number before checking its uniqueness.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('tag_number')) {
            $this->merge([
                'tag_number' => strtoupper(trim((string) $this->input('tag_number'))),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $animal = $this->route('animal');
        $ignoreId = $animal instanceof Animal ? $animal->id : null;
        $userId = $this->user()?->id ?? ($animal instanceof Animal ? $animal->user_id : null);

        return [
            'tag_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('animals', 'tag_number')
                    ->where(fn ($query) => $query->where('user_id', $userId))
                    ->ignore($ignoreId),
            ],
            'name' => ['nullable', 'string', 'max:255'],
            'species' => ['required', Rule::enum(Species::class)],
            'breed' => ['nullable', 'string', 'max:255'],
            'sex' => ['required', Rule::enum(AnimalSex::class)],
            'date_of_birth' => ['nullable', 'date', 'before_or_equal:today'],
            'status' => ['required', Rule::enum(AnimalStatus::class)],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tag_number.unique' => 'You already have an animal in your herd with this tag ID. Tag IDs must be unique within your farm.',
        ];
    }
}
