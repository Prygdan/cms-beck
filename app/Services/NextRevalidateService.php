<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NextRevalidateService
{
  public function revalidate(array $tags = [], array $paths = []): void
  {
    $frontendUrl = config('services.next.frontend_url');
    $secret = config('services.next.revalidate_secret');

    if (!$frontendUrl || !$secret) {
      return;
    }

    try {
      Http::timeout(5)->post($frontendUrl . '/api/revalidate', [
        'secret' => $secret,
        'tags' => $tags,
        'paths' => $paths,
      ]);
    } catch (\Throwable $e) {
      Log::warning('Next.js revalidation failed', [
        'message' => $e->getMessage(),
        'tags' => $tags,
        'paths' => $paths,
      ]);
    }
}

public function page(string $slug): void
{
  $this->revalidate(
    tags: [
      'pages',
      "page-{$slug}",
    ],
    paths: [
      $slug === 'home' ? '/' : "/{$slug}",
    ]
  );
  }
}