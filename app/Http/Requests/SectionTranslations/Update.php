<?php

namespace App\Http\Requests\SectionTranslations;

use Illuminate\Validation\Rule;

class Update extends Store {
  protected function sectionLocaleUniqueRule()
  {
    $sectionTranslation = $this->route('section_translation');

    return Rule::unique('section_translations')
        ->where(fn ($q) => $q->where('section_id', $this->section_id))
        ->ignore($sectionTranslation->id);
  }
}
