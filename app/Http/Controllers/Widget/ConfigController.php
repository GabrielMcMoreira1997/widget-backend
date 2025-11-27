<?php

namespace App\Http\Controllers\Widget;

use App\Http\Controllers\Controller;
use App\Models\Widget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class ConfigController extends Controller
{
    /**
     * Retorna o JSON de configuração do widget (published_config) validando o Hash.
     */
    public function getPublishedConfig(Request $request)
    {
        $authHash = $request->query('auth_hash');

        try {
            $payload = json_decode(Crypt::decrypt($authHash));

            if (time() > $payload->exp) {
                return response()->json(['message' => 'Token expirado.'], 401);
            }

            $widget = Widget::find($payload->widget_id);
            
            if (!$widget || !$widget->is_active || empty($widget->published_config)) {
                return response()->json(['message' => 'Configuração indisponível.'], 404);
            }
            
            // Retorna o JSON compilado
            return response()->json($widget->published_config);

        } catch (\Exception $e) {
            // Em caso de hash inválido ou erro de descriptografia
            return response()->json(['message' => 'Token inválido.'], 401);
        }
    }

    /**
     * Lógica para buscar artigos na Base de Conhecimento (Exemplo 4).
     */
    public function searchKnowledgeBase(Request $request)
    {
        // ... (Lógica para buscar artigos em KbArticle com base na query do usuário)
        
        return response()->json(['results' => []]);
    }
}