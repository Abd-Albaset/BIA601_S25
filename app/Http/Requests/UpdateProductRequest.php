<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50', Rule::unique('products', 'name')->ignore($this->product)],
            'name_ar' => ['required', 'string', 'max:50', Rule::unique('products', 'name_ar')->ignore($this->product)],

            'description' => ['nullable', 'string'],

            'description_ar' => ['nullable', 'string'],

            'category_id' => ['required', 'exists:categories,id'],

            'thumbnail' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp'],

            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['image', 'mimes:jpeg,png,jpg,webp'],

            'deleted_gallery_ids' => ['sometimes', 'array'],
            'deleted_gallery_ids.*' => ['exists:images,id'],

            'brand_en' => ['nullable', 'string', 'max:255'],
            'brand_ar' => ['nullable', 'string', 'max:255'],
            'model_en' => ['nullable', 'string', 'max:255'],
            'model_ar' => ['nullable', 'string', 'max:255'],
            'location_en' => ['nullable', 'string', 'max:255'],
            'location_ar' => ['nullable', 'string', 'max:255'],
            'mfd' => ['nullable', 'integer', 'digits:4', 'min:1900', 'max:' . date('Y')],
            'status_en' => ['nullable', 'string', 'max:255'],
            'status_ar' => ['nullable', 'string', 'max:255'],
            'engine_type' => ['nullable', 'string', 'max:255'],
            'engine_power' => ['nullable', 'string', 'max:255'],
            'odometer_reading' => ['nullable', 'string', 'max:255'],
            'price' => ['nullable', 'string', 'max:255'],
            'marketing_phrase_en' => ['nullable', 'string', 'max:255'],
            'marketing_phrase_ar' => ['nullable', 'string', 'max:255'],
            'tag' => ['nullable', 'string', 'max:255'],
        ];
    }
}
