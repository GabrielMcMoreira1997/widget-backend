<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Widget;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class WidgetTestingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Cria um Usuário de Teste (simulando o cliente)
        $testUser = User::firstOrCreate(
            ['email' => 'teste@widgetapp.com'],
            [
                'name' => 'Cliente Teste Loader',
                'password' => Hash::make('password'),
                // A api_key é gerada automaticamente no Model User, mas garantimos uma para referência fácil
                'api_key' => (string) Str::uuid(), 
            ]
        );

        // 2. Cria um Widget associado a este Usuário
        // O UUID (templateId) será gerado automaticamente pelo Model Widget.
        $widget = Widget::firstOrCreate(
            ['name' => 'Widget de Feedback Simples', 'user_id' => $testUser->id],
            [
                'allowed_domains' => ['localhost', '127.0.0.1', 'teste.com'], // Domínios de teste
                'is_active' => true,
                
                // Configuração mínima para simular a publicação
                'published_config' => [
                    'initial_step' => 'step_1',
                    'steps' => [
                        'step_1' => [
                            'type' => 'uiForm',
                            'title' => 'Olá! Teste do Loader.',
                            'elements' => [
                                ['id' => 'feedback_email', 'type' => 'email', 'label' => 'Seu E-mail:'],
                                ['type' => 'button', 'label' => 'Enviar Feedback', 'action' => 'submit']
                            ]
                        ]
                    ],
                    'settings' => ['color' => '#3B82F6', 'position' => 'bottom-right']
                ],
                
                // O draft_config pode ser vazio ou ter a estrutura inicial do React Flow
                'draft_config' => ['nodes' => [], 'edges' => []],
            ]
        );

        // 3. Informa as chaves para teste
        $this->command->info('--- Dados de Teste Criados ---');
        $this->command->info("👤 User API Key (apiKey): {$testUser->api_key}");
        $this->command->info("📝 Widget Template ID (templateId): {$widget->uuid}");
        $this->command->info(" ");
        $this->command->warn("🔑 Lembre-se de rodar 'php artisan migrate' primeiro.");
    }
}