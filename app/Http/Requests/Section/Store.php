<?php

namespace App\Http\Requests\Section;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            'page_id'   =>  ['required', 'integer', 'exists:pages,id'],
            'type'      =>  ['required', 'string', $this->pageUniqueRule()],
            'order'     =>  ['nullable', 'integer']
        ];
    }

    protected function pageUniqueRule()
    {
        return Rule::unique('sections')
            ->where(fn ($q) => $q->where('page_id', $this->page_id));
    }
}
