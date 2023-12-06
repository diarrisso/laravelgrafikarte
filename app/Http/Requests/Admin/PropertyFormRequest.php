<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class PropertyFormRequest extends FormRequest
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
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required'],
            'description' => ['required'],
            'surface' => ['required'],
            'rooms' => ['required'],
            'bedrooms' => ['required'],
            'floor' => ['required'],
            'price' => ['required'],
            'city' => ['required'],
            'address' => ['required'],
            'zip_code' => ['required'],
            'sold' => ['required'],
            'options' => ['array',  'exists:options,id', 'required'],
            'image_path' => ['image', 'max:2000']
        ];


    }
}
