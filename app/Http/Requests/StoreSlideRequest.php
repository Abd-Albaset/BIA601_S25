<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSlideRequest extends FormRequest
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
            'title' => ['required', 'string','unique:slides,title'],

            'title_ar' => ['required', 'string','unique:slides,title_ar'],

            'slogan' => ['required', 'string'],

            'slogan_ar' => ['required', 'string'],
            'slide' => ['required', 'image', 'mimes:jpeg,png,jpg,webp'],
        ];
    }
}
