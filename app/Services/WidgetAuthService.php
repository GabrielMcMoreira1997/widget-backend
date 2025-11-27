<?php

namespace App\Services;

use App\Models\Widget;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt; 

class WidgetAuthService
{
    public function validateAndGenerateToken(string $apiKey, string $templateId, string $origin)
    {
        $user = User::where('api_key', $apiKey)->first();
        if (!$user) {
            return null;
        }

        $widget = Widget::where('uuid', $templateId)
                        ->where('user_id', $user->id) 
                        ->where('is_active', true)
                        ->first();
                        
        if (!$widget) {
            return null;
        }

        $allowedDomains = $widget->allowed_domains;
        $originHost = parse_url($origin, PHP_URL_HOST) ?? $origin; // Pega o hostname da origem
        
        if (is_array($allowedDomains) && !in_array($originHost, $allowedDomains)) {
            return null;
        }
        
        $payload = [
            'widget_id' => $widget->id,
            'exp' => now()->addSeconds(60)->timestamp
        ];
        
        return Crypt::encrypt(json_encode($payload));
    }
}