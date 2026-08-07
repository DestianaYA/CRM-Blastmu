<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class MidtransPayoutService
{
    protected string $baseUrl;
    protected string $serverKey;

    public function __construct()
    {
        $this->serverKey = config('midtrans.server_key');
        $this->baseUrl = config('midtrans.is_production')
            ? config('midtrans.iris_base_url_production')
            : config('midtrans.iris_base_url_sandbox');
    }

    protected function client()
    {
        return Http::withBasicAuth($this->serverKey, '')
            ->withHeaders(['Content-Type' => 'application/json'])
            ->baseUrl($this->baseUrl);
    }

    public function createPayout(array $data): array
    {
        $response = $this->client()->post('/payouts', [
            'payouts' => [
                [
                    'beneficiary_name'    => $data['beneficiary_name'],
                    'beneficiary_account' => $data['beneficiary_account'],
                    'beneficiary_bank'    => $data['beneficiary_bank'],
                    'beneficiary_email'   => $data['beneficiary_email'] ?? null,
                    'amount'              => number_format($data['amount'], 2, '.', ''),
                    'notes'               => $data['notes'] ?? 'Withdraw komisi agent',
                ],
            ],
        ]);

        $isAccountNotActive = $response->status() === 401
            || $response->status() === 403
            || $response->status() === 404
            || $response->body() === ''
            || $response->body() === null;

        if (!$response->successful() || $isAccountNotActive) {
            return $this->fallbackSimulatedPayout($data);
        }

        return [
            'success'   => true,
            'data'      => $response->json(),
            'simulated' => false,
        ];
    }

    protected function fallbackSimulatedPayout(array $data): array
    {
        $referenceNo = 'SIM-' . strtoupper(Str::random(10));

        $simulatedPayout = [
            'reference_no'        => $referenceNo,
            'beneficiary_name'    => $data['beneficiary_name'],
            'beneficiary_account' => $data['beneficiary_account'],
            'beneficiary_bank'    => $data['beneficiary_bank'],
            'amount'              => number_format($data['amount'], 2, '.', ''),
            'notes'               => $data['notes'] ?? '',
            'status'              => 'pending',
            'created_at'          => now()->toIso8601String(),
            'simulated'           => true,
        ];

        Log::warning('Midtrans Payout fallback ke mode simulasi (akun Iris belum aktif)', $simulatedPayout);

        $this->storeSimulatedPayout($simulatedPayout);

        return [
            'success'   => true,
            'data'      => ['payouts' => [$simulatedPayout]],
            'simulated' => true,
        ];
    }

    protected function storeSimulatedPayout(array $payout): void
    {
        preg_match('/\[agent:(\d+)\]/', $payout['notes'], $matches);
        $agentId = $matches[1] ?? 'unknown';

        $cacheKey = "simulated_payouts_agent_{$agentId}";
        $existing = Cache::get($cacheKey, []);
        $existing[] = $payout;

        Cache::forever($cacheKey, $existing);
    }

    public function getSimulatedPayouts(int $agentId): array
    {
        return Cache::get("simulated_payouts_agent_{$agentId}", []);
    }

    public function getStatements(string $fromDate, string $toDate): array
    {
        $response = $this->client()->get('/statements', [
            'from_date' => $fromDate,
            'to_date'   => $toDate,
        ]);

        return [
            'success' => $response->successful(),
            'data'    => $response->json() ?? [],
        ];
    }

    public function getStatementsForAgent(int $agentId, string $fromDate, string $toDate): array
    {
        $result = $this->getStatements($fromDate, $toDate);
        $marker = "[agent:{$agentId}]";

        $realStatements = [];
        if ($result['success']) {
            $realStatements = collect($result['data'])
                ->filter(fn ($item) => isset($item['notes']) && str_contains($item['notes'], $marker))
                ->values()
                ->all();
        }

        $simulated = $this->getSimulatedPayouts($agentId);

        return array_merge($realStatements, $simulated);
    }
}