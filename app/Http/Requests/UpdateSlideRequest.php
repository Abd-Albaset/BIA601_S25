<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSlideRequest extends FormRequest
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
//        dd($this->slide);
//        \Log::info('Validating Slide Update', [
//            'slide_id' => $this->slide->id,
//            'title' => $this->input('title'),
//        ]);
        return [
            'title' => ['required', 'string', Rule::unique('slides', 'title')->ignore($this->route('slide')->id)],

            'title_ar' => ['required', 'string', Rule::unique('slides', 'title_ar')->ignore($this->route('slide')->id)],

            'slogan' => ['required', 'string', Rule::unique('slides', 'slogan')->ignore($this->route('slide')->id)],

            'slogan_ar' => ['required', 'string', Rule::unique('slides', 'slogan_ar')->ignore($this->route('slide')->id)],

            'slide' => [ 'image', 'mimes:jpeg,png,jpg,webp'],
        ];

    }
}
