<?php

namespace App\Services;

use App\Models\NotificationLog;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class MetaWhatsAppCloudApi
{
    public function sendTemplate(NotificationLog $log, string $recipient, array $variables, string $bodyTemplate): void
    {
        $token = config('services.beautyfly.meta_whatsapp_token');
        $phoneNumberId = config('services.beautyfly.meta_whatsapp_phone_number_id');
        $version = config('services.beautyfly.meta_graph_version');
        $templateName = config('services.beautyfly.whatsapp_templates.'.$log->event);
        $language = config('services.beautyfly.whatsapp_template_language');
        $parameterFormat = config('services.beautyfly.whatsapp_template_parameter_format');

        if (! $token || ! $phoneNumberId || ! $version || ! $templateName || ! $language || $parameterFormat !== 'named') {
            throw new RuntimeException('Meta WhatsApp is missing its API version, credentials, language, or approved event template mapping.');
        }

        if (! preg_match('/^v\d+\.\d+$/', $version) || ! preg_match('/^[a-z0-9_]{1,512}$/', $templateName)) {
            throw new RuntimeException('The Meta Graph API version or approved WhatsApp template name is invalid.');
        }

        preg_match_all('/\{(name|service|date|time|session_no|booking_id)\}/', $bodyTemplate, $matches);
        $parameterNames = array_values(array_unique($matches[1]));
        $parameters = array_map(
            fn (string $name): array => [
                'type' => 'text',
                'parameter_name' => $name,
                'text' => $variables['{'.$name.'}'] ?? '',
            ],
            $parameterNames,
        );
        $components = $parameters
            ? [['type' => 'body', 'parameters' => $parameters]]
            : [];

        Http::withToken($token)
            ->acceptJson()
            ->asJson()
            ->timeout(20)
            ->post("https://graph.facebook.com/{$version}/{$phoneNumberId}/messages", [
                'messaging_product' => 'whatsapp',
                'recipient_type' => 'individual',
                'to' => preg_replace('/\D+/', '', $recipient),
                'type' => 'template',
                'template' => [
                    'name' => $templateName,
                    'language' => ['code' => $language],
                    'components' => $components,
                ],
            ])
            ->throw();
    }
}
