<?php

namespace App\Http\Requests\SectionTranslations;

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
            'section_id'    => ['required', 'integer', 'exists:sections,id'],
            'locale'        => ['required', 'string', $this->sectionLocaleUniqueRule()],
            'data'          => ['required', 'array']
        ];
    }

    protected function sectionLocaleUniqueRule()
    {
        return Rule::unique('section_translations')
            ->where(fn ($q) => $q->where('section_id', $this->section_id));
    }
}
