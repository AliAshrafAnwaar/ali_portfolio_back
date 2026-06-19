<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Traits\HandlesApiExceptions;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class MessageController extends Controller
{
    use HandlesApiExceptions;

    private const TTL = 3600;

    private const ALLOWED_LOCALES = ['en', 'ar'];

    /**
     * Return all translations for a given locale.
     */
    public function __invoke(Request $request, string $locale = 'en'): JsonResponse
    {
        return $this->handle(function () use ($locale) {
            if (! in_array($locale, self::ALLOWED_LOCALES, true)) {
                $locale = 'en';
            }

            $messages = Cache::remember(
                "messages.{$locale}",
                self::TTL,
                fn () => $this->loadMessages($locale),
            );

            return response()->json([
                'locale' => $locale,
                'messages' => $messages,
            ]);
        });
    }

    /**
     * @return array<string, mixed>
     */
    private function loadMessages(string $locale): array
    {
        app()->setLocale($locale);

        $messages = trans('messages');

        return is_array($messages) ? $messages : [];
    }
}
