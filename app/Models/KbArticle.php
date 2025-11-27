<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KbArticle extends Model
{
    protected $fillable = [
        'kb_category_id',
        'title',
        'content',
        'is_published',
        'views_count',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    /**
     * Um Artigo pertence a uma Categoria.
     */
    public function category()
    {
        return $this->belongsTo(KbCategory::class, 'kb_category_id');
    }
}