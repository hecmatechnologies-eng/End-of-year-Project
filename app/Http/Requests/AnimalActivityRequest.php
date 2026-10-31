<?php

namespace App\Http\Requests;

use App\Enums\ActivityType;
use App\Enums\AnimalStatus;
use App\Models\Animal;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class AnimalActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = [
            'type' => ['required', Rule::enum(ActivityType::class)],
            'occurred_on' => ['required', 'date', 'before_or_equal:today'],
            'disease' => ['nullable', 'string', 'max:100'],
            'drug_administered' => ['nullable', 'string', 'max:150'],
            'dosage' => ['nullable', 'string', 'max:60'],
            'next_due_date' => ['nullable', 'date', 'after_or_equal:occurred_on'],
            'amount' => ['nullable', 'numeric', 'min:0', 'max:999999999', 'required_if:type,sale'],
            'administered_by' => ['nullable', 'string', 'max:100'],
            'batch_number' => ['nullable', 'string', 'max:60'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'metadata' => ['nullable', 'array'],
        ];

        if (! $this->route('animal')) {
            $rules['animal_id'] = ['required', 'integer', 'exists:animals,id'];
        }

        return $rules;
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $animal = $this->route('animal') ?? Animal::find($this->input('animal_id'));

                if ($animal instanceof Animal && $animal->status !== AnimalStatus::Alive) {
                    $validator->errors()->add(
                        'type',
                        'New activities can only be recorded for an animal that is still alive.',
                    );
                }
            },
        ];
    }
}
