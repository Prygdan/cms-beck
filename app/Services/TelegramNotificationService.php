<?php

namespace App\Services;

use App\Models\Lead;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramNotificationService
{
  public function sendLead(Lead $lead): void
  {
    $token = config('services.telegram.bot_token');
    $chatId = config('services.telegram.chat_id');

    if (!$token || !$chatId) {
      Log::warning('Telegram credentials are not configured.');
      return;
    }

    $message = $this->buildLeadMessage($lead);

    try {
      Http::asForm()->post("https://api.telegram.org/bot{$token}/sendMessage", [
        'chat_id' => $chatId,
        'text' => $message,
        'parse_mode' => 'HTML',
      ]);
    } catch (\Throwable $e) {
      Log::error('Telegram notification failed', [
        'message' => $e->getMessage(),
        'lead_id' => $lead->id,
      ]);
    }
  }

    private function buildLeadMessage(Lead $lead): string
    {
      return trim("
🛒 <b>Нова заявка з форми!</b>

👤 <b>Клієнт:</b> {$this->e($lead->name)}
📞 <b>Телефон:</b> {$this->e($lead->phone)}
💬 <b>Зв'язок:</b> {$this->e($lead->connect_type)}
" . ($lead->solution ? "📦 <b>Послуга:</b> {$this->e($lead->solution)}\n" : "") . "
" . ($lead->message ? "📝 <b>Коментар:</b> {$this->e($lead->message)}" : ""));
    }

    private function e(?string $value): string
    {
      return htmlspecialchars($value ?? '-', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}