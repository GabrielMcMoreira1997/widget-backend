<?php

namespace App\Services;

class WidgetCompilerService
{
    /**
     * Converte o grafo do React Flow (nodes e edges) em um JSON otimizado para o Widget.
     * * @param array $draftConfig O array 'draft_config' do Model Widget (nodes e edges)
     * @return array O array 'published_config'
     */
    public function compile(array $draftConfig): array
    {
        $nodes = $draftConfig['nodes'] ?? [];
        $edges = $draftConfig['edges'] ?? [];
        
        $steps = [];
        $logic = [];
        $initialStepId = null;

        // 1. Processar Nós (Nodes): Montar a estrutura de Steps (UI)
        foreach ($nodes as $node) {
            $nodeId = $node['id'];
            $nodeData = $node['data'];
            $nodeType = $node['type'];

            // O primeiro nó de UI (Formulário/Step) é geralmente o ponto de entrada
            if ($initialStepId === null && $nodeType === 'uiForm') {
                $initialStepId = $nodeId;
            }

            // A. Gerar Steps (UI)
            if ($nodeType === 'uiForm' || $nodeType === 'uiChat' || $nodeType === 'uiKnowledgeBase') {
                $steps[$nodeId] = $this->compileStep($nodeType, $nodeData);
            }

            // B. Gerar Lógica (Actions/Conditions)
            if ($nodeType === 'logicCondition' || $nodeType === 'uiForm') {
                // Nodes de formulário podem conter botões que disparam lógica
                // Nodes de condição pura (como o Exemplo 2: CONDIÇÃO)
                
                // Mapeia a lógica de saída (Handles) de cada nó
                $compiledLogic = $this->compileLogic($nodeId, $nodeData, $edges);
                if (!empty($compiledLogic)) {
                    $logic[$nodeId] = $compiledLogic;
                }
            }
        }

        // 2. Resolver as referências de "next_step" dentro da lógica
        // Isso é crucial para que a lógica saiba para qual step ir após a ação
        $this->resolveLogicDestinations($logic, $edges, $nodes);

        return [
            'initial_step' => $initialStepId,
            'steps' => $steps,
            'logic' => $logic,
            // Adicionar metadados globais (cores, ícones, etc.)
            'settings' => $draftConfig['settings'] ?? [] 
        ];
    }

    /**
     * Converte os dados do Nó de UI para a estrutura do Step do Widget.
     * @param string $type
     * @param array $data
     * @return array
     */
    protected function compileStep(string $type, array $data): array
    {
        $step = [
            'type' => $type, // 'uiForm', 'uiChat', etc.
            'title' => $data['title'] ?? null,
        ];

        // Se for um formulário, mapear os elementos (label, input, select)
        if ($type === 'uiForm') {
            $step['elements'] = $data['elements'] ?? []; 
            // Os 'elements' são arrastados no painel admin (ex: 'input', 'textarea', 'button')
        }
        
        // Se for Base de Conhecimento, referenciar a configuração
        if ($type === 'uiKnowledgeBase') {
            $step['kb_root_id'] = $data['kb_root_id'] ?? null;
        }

        return $step;
    }

    /**
     * Extrai as regras de lógica (condições e ações) de um nó.
     * @param string $sourceNodeId
     * @param array $nodeData
     * @param array $edges
     * @return array
     */
    protected function compileLogic(string $sourceNodeId, array $nodeData, array $edges): array
    {
        $logicRules = [];

        // Exemplo: Lógica de um botão dentro de um Nó de Formulário
        if (isset($nodeData['submit_action']) && is_array($nodeData['submit_action'])) {
            // O botão do formulário tem regras IF/THEN/ELSE
            foreach ($nodeData['submit_action'] as $rule) {
                $logicRules[] = $rule; 
            }
        }
        
        // Exemplo: Lógica de um Nó de Condição Pura (Exemplo 2: CONDIÇÃO)
        if (isset($nodeData['condition_rules']) && is_array($nodeData['condition_rules'])) {
             foreach ($nodeData['condition_rules'] as $rule) {
                $logicRules[] = $rule; 
            }
        }
        
        return $logicRules;
    }

    /**
     * Usa as arestas (edges) para conectar as ações de lógica aos próximos Steps/Integrações.
     * @param array $logic
     * @param array $edges
     * @param array $nodes
     * @return void
     */
    protected function resolveLogicDestinations(array &$logic, array $edges, array $nodes): void
    {
        // Percorre cada bloco de lógica definido
        foreach ($logic as $sourceNodeId => &$rules) {
            
            // Percorre as regras (IF/THEN) dentro do bloco
            foreach ($rules as &$rule) {
                // O 'targetHandle' identifica o ponto de saída condicional do nó no React Flow
                $targetHandle = $rule['handle_id'] ?? 'default'; // Ex: 'bug_output', 'feedback_output', 'star_gt_3'

                // Encontra a aresta que sai do nó fonte (sourceNodeId) pelo handle correto
                foreach ($edges as $edge) {
                    if ($edge['source'] === $sourceNodeId && $edge['sourceHandle'] === $targetHandle) {
                        $targetNodeId = $edge['target'];
                        $targetNode = collect($nodes)->firstWhere('id', $targetNodeId);

                        if ($targetNode) {
                            $targetNodeType = $targetNode['type'];
                            
                            // Mapeia o nó de destino do React Flow para a ação do Widget
                            if ($targetNodeType === 'uiForm' || $targetNodeType === 'uiChat' || $targetNodeType === 'uiKnowledgeBase') {
                                // Ação: Mudar para o próximo Step (Navegação)
                                $rule['then']['action'] = 'navigate';
                                $rule['then']['params']['next_step'] = $targetNodeId;

                            } elseif ($targetNodeType === 'actionIntegration') {
                                // Ação: Disparar integração no backend (Server-side action)
                                $rule['then']['action'] = 'integration_trigger';
                                $rule['then']['params']['integration_id'] = $targetNode['data']['integration_id'];
                                $rule['then']['params']['integration_provider'] = $targetNode['data']['provider']; 
                                
                            } elseif ($targetNodeType === 'actionEmail') {
                                // Ação: Disparar email
                                $rule['then']['action'] = 'send_email';
                                $rule['then']['params']['to'] = $targetNode['data']['recipient'];
                                
                            }
                            // Parar após encontrar a regra de destino correta
                            break; 
                        }
                    }
                }
            }
        }
    }
}