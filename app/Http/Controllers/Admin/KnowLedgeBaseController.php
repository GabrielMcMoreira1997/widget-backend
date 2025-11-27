<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KbCategory;
use App\Models\KbArticle;
use Illuminate\Http\Request;

class KnowledgeBaseController extends Controller
{
    // --- CATEGORIAS ---

    public function storeCategory(Request $request)
    {
        $request->validate(['name' => 'required', 'widget_id' => 'required|exists:widgets,id']);
        // Certificar que o widget pertence ao usuário
        
        $category = KbCategory::create($request->all());
        return response()->json($category, 201);
    }
    
    // --- ARTIGOS ---

    public function storeArticle(Request $request)
    {
        $request->validate(['title' => 'required', 'content' => 'required', 'kb_category_id' => 'required|exists:kb_categories,id']);
        
        $article = KbArticle::create($request->all());
        return response()->json($article, 201);
    }

    // ... Outros métodos: indexCategory, updateCategory, indexArticle, updateArticle, etc.
}