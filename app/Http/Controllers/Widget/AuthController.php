<?php

namespace App\Http\Controllers\Widget;

use App\Http\Controllers\Controller;
use App\Services\WidgetAuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(WidgetAuthService $authService)
    {
        $this->authService = $authService;
    }

    public function authenticate(Request $request)
    {
        $apiKey = $request->query('apiKey');
        $templateId = $request->query('templateId');
        
        $origin = $request->header('host'); 

        $authHash = $this->authService->validateAndGenerateToken($apiKey, $templateId, $origin);
        if ($authHash) {
            return response()->json([
                'success' => true,
                'auth_hash' => $authHash,
                'widget_bundle_url' => env('ASSETS_BASE_URL', 'http://localhost:8000') . '/dist/widget-main.js', 
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Unauthorized or invalid configuration.'
        ], 401);
    }
}