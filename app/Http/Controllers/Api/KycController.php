<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\IdentityPassService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KycController extends Controller
{
    protected $identityPass;

    public function __construct(IdentityPassService $identityPass)
    {
        $this->identityPass = $identityPass;
    }

    public function submit(Request $request)
    {
        $request->validate([
            'type' => 'required|in:bvn,nin',
            'number' => 'required|string',
            // Add more validation as needed (e.g. name matching for BVN)
        ]);

        $user = $request->user();
        $type = $request->type;
        $number = $request->number;

        try {
            $response = null;
            if ($type === 'bvn') {
                $response = $this->identityPass->verifyBVN($number);
            } elseif ($type === 'nin') {
                $response = $this->identityPass->verifyNIN($number);
            }

            // Logic to verify response matches user details (simplified for MVP)
            if ($response && ($response['status'] ?? false) == true) {
                 $user->update([
                    'kyc_level' => 1, // Or logic based on type
                    'kyc_status' => 'verified',
                     // Store verification data if needed, ensuring PII is handled securely
                ]);

                return response()->json([
                    'status' => 'success',
                    'message' => 'KYC verified successfully',
                    'data' => $response
                ]);
            }

            return response()->json([
                'status' => 'error',
                'message' => 'Verification failed',
                'data' => $response
            ], 400);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function status(Request $request)
    {
        return response()->json([
            'kyc_level' => $request->user()->kyc_level,
            'kyc_status' => $request->user()->kyc_status,
        ]);
    }
}
