<?php

namespace App\Services;

use App\Models\Page;

class PageTransformer
{
    public function transform(Page $page): array
    {
        $translation = $page->translations->first();

        return [
            'id' => $page->id,
            'slug' => $page->slug,
            'title' => $translation?->title,

            'seo' => [
                'meta_title' => $translation?->meta_title,
                'meta_description' => $translation?->meta_description,
                'meta_keywords' => $translation?->meta_keywords,
                'og_title' => $translation?->og_title,
                'og_description' => $translation?->og_description,
                'og_image' => $translation?->og_image,
                'canonical_url' => $translation?->canonical_url,
                'seo_index' => $translation?->seo_index ?? 'index',
            ],

            'sections' => $page->sections->map(function ($section) {
                $translation = $section->translations->first();

                return [
                    'id' => $section->id,
                    'type' => $section->type,
                    'variant' => $section->variant,
                    'data' => $translation?->data ?? [],
                ];
            })->values(),
        ];
    }
}