<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class FonnteService
{
    protected string $baseUrl;
    protected string $accountToken;

    public function __construct()
    {
        $this->baseUrl = config('services.fonnte.base_url');
        $this->accountToken = config('services.fonnte.account_token');
    }

    public function addDevice(
        string $name,
        string $phone,
        string $personal = 'false',
        string $group = 'false',
        string $autoread = 'false'
    ): array {
        $response = Http::asForm()
            ->withHeaders([
                'Authorization' => $this->accountToken,
            ])
            ->post($this->baseUrl . '/add-device', [
                'name'     => $name,
                'device'   => $phone,
                'autoread' => $autoread,
                'personal' => $personal,
                'group'    => $group,
            ]);
    
        $json = $response->json() ?? [];
    
        \Log::info('Fonnte addDevice response', [
            'status_code' => $response->status(),
            'json'        => $json,
            'account_token' => $this->accountToken,
        ]);
    
        return $json;
    }

    public function getQr(string $deviceToken, string $phone): array
{
    $response = Http::asForm()
        ->withHeaders([
            'Authorization' => $deviceToken, // ✅ pakai device token, konsisten dengan function lain
        ])
        ->post($this->baseUrl . '/qr', [
            'type'      => 'qr',
            'whatsapp'  => $phone,
        ]);

    $json = $response->json() ?? [];

    \Log::info('Fonnte getQr raw response', ['result' => $json]);

    return $json;
}
    public function sendMessage(string $deviceToken, string $target, string $message, string $delay = '3', ?string $fileUrl = null): array
    {
        $payload = [
            'target'      => $target,
            'message'     => $message,
            'delay'       => $delay,
            'countryCode' => '62',
        ];

        if ($fileUrl) {
            $payload['url'] = $fileUrl;
        }

        $response = Http::asForm()
            ->withHeaders([
                'Authorization' => $deviceToken,
            ])
            ->post($this->baseUrl . '/send', $payload);

        return $response->json() ?? [];
    }

    public function sendBulkMessages(string $deviceToken, array $messages): array
    {
        $response = Http::asForm()
            ->withHeaders([
                'Authorization' => $deviceToken,
            ])
            ->post($this->baseUrl . '/send', [
                'data' => json_encode($messages),
            ]);

        return $response->json() ?? [];
    }

    public function checkStatus(string $deviceToken): array
    {
        $response = Http::asForm()
            ->withHeaders([
                'Authorization' => $deviceToken,
            ])
            ->post($this->baseUrl . '/device');

        return $response->json() ?? [];
    }

    public function deleteDevice(string $deviceToken): array
    {
        // FIX: hapus dd(), return json langsung
        $response = Http::asForm()
            ->withHeaders([
                'Authorization' => $deviceToken,
            ])
            ->post($this->baseUrl . '/delete-device');

        return $response->json() ?? [];
    }

    public function disconnectDevice(string $deviceToken): array
    {
        $response = Http::asForm()
            ->withHeaders([
                'Authorization' => $deviceToken,
            ])
            ->post($this->baseUrl . '/disconnect');

        return $response->json() ?? [];
    }
}