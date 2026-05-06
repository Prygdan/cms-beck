<?php

namespace App\Http\Requests\Section;

class Update extends Store {
  public function rules(): array
  {
    return [
      'type' => ['sometimes', 'required', 'string', 'max:255'],
      'variant' => ['nullable', 'string', 'max:255'],
      'order' => ['nullable', 'integer', 'min:0'],
      'is_active' => ['sometimes', 'boolean'],
    ];
  }
}
