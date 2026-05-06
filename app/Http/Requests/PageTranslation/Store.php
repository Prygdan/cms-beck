<?php

namespace App\Http\Requests\PageTranslation;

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
            'page_id'   => ['required', 'integer', 'exists:pages,id'],
            'locale'    => [
                'required', 'string', 'max:10',
                Rule::in(config('locale')),  $this->pageLocaleUniqueRule()
            ],
            'title'             => ['required', 'string', 'max:255'],

            'meta_title'        => ['nullable', 'string', 'max:255'],
            'meta_description'  => ['nullable', 'string'],
            'meta_keywords'     => ['nullable', 'string', 'max:255'],

            'og_title'          => ['nullable', 'string', 'max:255'],
            'og_description'    => ['nullable', 'string'],
            'og_image'          => ['nullable', 'string'],

            'canonical_url'     => ['nullable', 'string', 'max:255'],
            'seo_index'         => ['nullable', 'string', 'max:50'],
        ];
    }

    public function attributes()
    {
        return [
            'page_id'           =>  'Сторінка',
            'locale'            =>  'Мова',
            'title'             =>  'Заголовок',
            'meta_title'        =>  'Мета заголовк',
            'meta_description'  =>  'Мета опис',
            'meta_keywords'     =>  'Ключові слові',
            'og_title'          =>  'OG:title',
            'og_description'    =>  'OG:description',
            'og_image'          =>  'OG:image',
            'canonical_url'     =>  'Canonical URL',
            'seo_index'         =>  'SEO index',
        ];
    }

    protected function pageLocaleUniqueRule()
    {
        return Rule::unique('page_translations')
            ->where(fn ($q) => $q->where('page_id', $this->page_id));
    }
}
