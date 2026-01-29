<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Exception;

class IdentityPassService
{
    protected string $baseUrl;
    protected string $apiKey;
    protected string $appId;

    public function __construct()
    {
        $this->baseUrl = config('services.identitypass.base_url', 'https://api.identitypass.com/api/v2');
        $this->apiKey = config('services.identitypass.api_key');
        $this->appId = config('services.identitypass.app_id');
    }

    protected function request(string $method, string $endpoint, array $data = [])
    {
        $headers = [
            'x-api-key' => $this->apiKey,
            'app-id' => $this->appId,
            'Content-Type' => 'application/json',
        ];

        $response = Http::withHeaders($headers)->$method("{$this->baseUrl}/{$endpoint}", $data);

        if ($response->failed()) {
            throw new Exception("IdentityPass Error: " . $response->body());
        }

        return $response->json();
    }

    public function verifyBVN(string $bvn)
    {
        return $this->request('post', 'biometrics/merchant/data/verification/bvn', [
            'number' => $bvn,
        ]);
    }

    public function verifyNIN(string $nin)
    {
        return $this->request('post', 'biometrics/merchant/data/verification/nin', [
            'number' => $nin,
        ]);
    }

    public function verifyCAC(string $rcNumber, string $companyName)
    {
        return $this->request('post', 'business/verification/cac', [
            'rc_number' => $rcNumber,
            'company_name' => $companyName,
        ]);
    }

    public function verifyTIN(string $tin)
    {
        return $this->request('post', 'business/verification/tin', [
            'number' => $tin,
        ]);
    }
}
