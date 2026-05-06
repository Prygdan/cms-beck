<?php

namespace App\Http\Requests\SectionTranslations;

use Illuminate\Validation\Rule;

class Update extends Store {
  public function rules(): array
  {
    return [
      'locale' => [
                'sometimes',
                'required',
                'string',
                'max:10',
                Rule::unique('section_translations')
                    ->where('section_id', $this->section_id)
                    ->ignore($this->id),
            ],
            'data' => ['nullable', 'array'],
    ];
  }
}
