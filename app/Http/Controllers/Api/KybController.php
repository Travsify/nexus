<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Services\IdentityPassService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KybController extends Controller
{
    protected $identityPass;

    public function __construct(IdentityPassService $identityPass)
    {
        $this->identityPass = $identityPass;
    }

    public function verifyBusiness(Request $request)
    {
        $request->validate([
            'business_name' => 'required|string',
            'registration_number' => 'required|string',
            'tin' => 'nullable|string',
        ]);

        $user = $request->user();

        // 1. Verify CAC
        try {
            $cacResponse = $this->identityPass->verifyCAC($request->registration_number, $request->business_name);

            if (($cacResponse['status'] ?? false) !== true) {
                 return response()->json(['message' => 'CAC Verification failed', 'details' => $cacResponse], 400);
            }

             // 2. Create Business Record
            $business = Business::create([
                'user_id' => $user->id,
                'business_name' => $request->business_name, // Or use name from CAC response
                'registration_number' => $request->registration_number,
                'tin' => $request->tin,
                'country_code' => 'NG', // Default for now
                'kyb_status' => 'verified', // Simplified
                'identitypass_response' => $cacResponse,
                'verified_at' => now(),
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Business verified successfully',
                'data' => $business
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
