<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Integration;
use Illuminate\Http\Request;

class IntegrationController extends Controller
{
    /**
     * Lista as integrações do usuário.
     */
    public function index(Request $request)
    {
        return response()->json($request->user()->integrations()->paginate(10));
    }

    /**
     * Armazena uma nova integração (as credenciais serão criptografadas pelo Model).
     */
    public function store(Request $request)
    {
        $request->validate([
            'provider' => 'required|in:jira,slack,smtp,webhook',
            'name' => 'required|string',
            'credentials' => 'required|array', // Dados brutos que o Model criptografará
        ]);

        $integration = $request->user()->integrations()->create($request->all());

        return response()->json($integration, 201);
    }

    /**
     * Atualiza as credenciais de integração.
     */
    public function update(Request $request, Integration $integration)
    {
        // Policy: Garante que o usuário pode atualizar
        $this->authorize('update', $integration); 

        // Os dados 'credentials' serão novamente criptografados se alterados.
        $integration->update($request->all());
        
        // Nota: O Model retorna os dados DESCRIPTOGRAFADOS ao ser lido.
        return response()->json($integration);
    }
    
    // ... index, show, destroy
}