<?php

namespace App\Http\Requests\Section;

use Illuminate\Foundation\Http\FormRequest;

class Store extends FormRequest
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
            'page_id'   => ['required', 'integer', 'exists:pages,id'],
            'type'      => ['required', 'string', 'max:255'],
            'variant'   => ['nullable', 'string', 'max:255'],
            'order'     => ['nullable', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function attributes()
    {
        return [
            'page_id'   =>  'Сторінка',
            'type'      =>  'Тип',
            'variant'   =>  'Варіант',
            'order'     =>  'Послідовність',
            'is_active' =>  'Статус',
        ];
    }
}
