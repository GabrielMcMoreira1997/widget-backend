<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('widgets', function (Blueprint $table) {
        $table->id();
        $table->uuid('uuid')->unique(); 
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('name');
        $table->json('allowed_domains')->nullable();
        
        // CONFIGURAÇÃO VISUAL (React Flow)
        // Salva a estrutura de nós (nodes) e conexões (edges) crua
        $table->json('draft_config')->nullable(); 
        
        // CONFIGURAÇÃO COMPILADA (Para o Widget)
        // O JSON limpo e otimizado que o JS vai ler (Steps, Logic, Layout)
        $table->json('published_config')->nullable();         

        $table->json('appearance_settings')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();
        $table->softDeletes();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('widgets');
    }
};
