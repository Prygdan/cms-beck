<?php

namespace App\Http\Requests\Section;

use Illuminate\Validation\Rule;

class Update extends Store {
  protected function pageUniqueRule()
    {
      return Rule::unique('sections')
          ->where(fn ($q) => $q->where('page_id', $this->page_id))
          ->ignore($this->section->id);
    }
}
