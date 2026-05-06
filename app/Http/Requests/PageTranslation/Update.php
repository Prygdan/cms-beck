<?php

namespace App\Http\Requests\PageTranslation;

use Illuminate\Validation\Rule;

class Update extends Store
{
    public function rules(): array
    {
      return [
        'title' => ['sometimes', 'required', 'string', 'max:255'],

        'meta_title' => ['nullable', 'string', 'max:255'],
        'meta_description' => ['nullable', 'string'],
        'meta_keywords' => ['nullable', 'string', 'max:255'],

        'og_title' => ['nullable', 'string', 'max:255'],
        'og_description' => ['nullable', 'string'],
        'og_image' => ['nullable', 'string'],

        'canonical_url' => ['nullable', 'string', 'max:255'],
        'seo_index' => ['nullable', 'string', 'max:50'],
      ];
    }

    protected function pageLocaleUniqueRule()
    {
      $pageTranslation = $this->route('pageTranslation');

      $pageId = $this->input('page_id', $pageTranslation->page_id);

      return Rule::unique('page_translations', 'locale')
          ->where(fn ($q) => $q->where('page_id', $pageId))
          ->ignore($pageTranslation->id);
    }
}