<?php

namespace App\Http\Requests;

use App\Enums\AnimalStatus;
use App\Models\Listing;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListingRequest extends FormRequest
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
        $listing = $this->route('listing');
        $isUpdate = $listing instanceof Listing;
        $maxPhotos = (int) config('tulime.max_listing_photos');

        return [
            'animal_id' => $isUpdate
                ? ['prohibited']
                : [
                    'required',
                    'integer',
                    Rule::exists('animals', 'id')->where(function ($query): void {
                        $query->where('user_id', $this->user()->id)
                            ->where('status', AnimalStatus::Alive->value);
                    }),
                    Rule::unique('listings', 'animal_id'),
                ],
            'asking_price' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'description' => ['nullable', 'string', 'max:5000'],
            'messages_enabled' => ['required', 'boolean'],
            'photos' => ['sometimes', 'array', 'max:'.$maxPhotos],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }
}
