<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class BlogfilterRequest extends FormRequest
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
                'title' => ['required|unique:posts|max:255'] ,
                'content' => ['required', 'regexp:/^[a-z0-9\-]$/'],
                'slug' =>   ['required']
        ];
    }

    protected function preparVorValidation() {

        $this->merge([
            'slug' => $this->input('slug')?: Str::slug($this->input('title'))
        ]);

    }
}
