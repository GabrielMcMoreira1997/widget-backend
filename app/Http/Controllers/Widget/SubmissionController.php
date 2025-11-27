<?php

namespace App\Http\Controllers\Widget;

use App\Http\Controllers\Controller;
use App\Models\WidgetSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use App\Models\Widget;

class SubmissionController extends Controller
{
    /**
     * Recebe e armazena os dados do formulário submetido.
     */
    public function store(Request $request)
    {
        // 1. Validar se o request é legítimo (pode usar o auth_hash ou templateId)
        // Usaremos o templateId neste exemplo, mas é mais seguro usar o hash se possível.
        $widget = Widget::where('uuid', $request->input('templateId'))->first();

        if (!$widget || !$widget->is_active) {
            return response()->json(['message' => 'Widget não encontrado ou inativo.'], 404);
        }

        // 2. Salvar a submissão
        $submission = WidgetSubmission::create([
            'widget_id' => $widget->id,
            'payload' => $request->input('formData'), // Os dados do formulário
            'metadata' => [ // Dados coletados para contexto e segurança
                'ip_address' => $request->ip(),
                'user_agent' => $request->header('User-Agent'),
                'referer' => $request->header('Referer')
            ],
            'status' => 'pending' // Inicialmente pendente
        ]);

        // 3. TODO: Disparar a lógica de integração (Jira, Email, etc.)
        // Isso deve ser feito de forma assíncrona (Jobs/Queue) para não atrasar a resposta ao usuário.
        // dispatch(new ProcessSubmissionJob($submission));

        return response()->json(['message' => 'Dados enviados com sucesso.'], 201);
    }
}