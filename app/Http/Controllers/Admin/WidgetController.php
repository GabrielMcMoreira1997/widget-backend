<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Widget;
use Illuminate\Http\Request;
use App\Services\WidgetCompilerService; // TODO: Criar este service

class WidgetController extends Controller
{
    /**
     * Lista todos os widgets do usuário autenticado.
     */
    public function index(Request $request)
    {
        $widgets = $request->user()->widgets()->paginate(10);
        return response()->json($widgets);
    }

    /**
     * Cria um novo widget.
     */
    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);

        $widget = $request->user()->widgets()->create([
            'name' => $request->input('name'),
            // Configurações iniciais vazias
            'draft_config' => ['nodes' => [], 'edges' => []], 
        ]);
        
        return response()->json($widget, 201);
    }
    
    /**
     * Mostra o widget e seu draft_config (para o React Flow carregar).
     */
    public function show(Widget $widget)
    {
        // Policy: Garante que o usuário é dono do widget.
        $this->authorize('view', $widget); 
        return response()->json($widget);
    }

    /**
     * Atualiza o rascunho (draft_config) do widget.
     */
    public function update(Request $request, Widget $widget)
    {
        $this->authorize('update', $widget);
        
        $request->validate([
            'draft_config' => 'required|array',
            'name' => 'nullable|string'
        ]);

        $widget->update($request->only(['name', 'draft_config', 'appearance_settings', 'allowed_domains']));

        return response()->json($widget);
    }

    /**
     * Converte o draft_config (grafo do React Flow) em published_config (JSON do Widget).
     */
    public function publish(Request $request, Widget $widget, WidgetCompilerService $compiler)
    {
        $this->authorize('update', $widget);
        
        // 1. Compilar o grafo em JSON otimizado
        $compiledConfig = $compiler->compile($widget->draft_config);

        // 2. Salvar e publicar
        $widget->update([
            'published_config' => $compiledConfig,
            'is_active' => true,
        ]);

        return response()->json(['message' => 'Widget publicado com sucesso.', 'config' => $compiledConfig]);
    }
}