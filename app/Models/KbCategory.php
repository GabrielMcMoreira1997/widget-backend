<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KbCategory extends Model
{
    protected $fillable = [
        'widget_id',
        'name',
        'slug',
        'parent_id',
        'order_index',
    ];

    /**
     * Uma categoria pertence a um Widget (quando usada como base de conhecimento).
     */
    public function widget()
    {
        return $this->belongsTo(Widget::class);
    }

    /**
     * Relacionamento para a Categoria Pai (Nó acima).
     */
    public function parent()
    {
        return $this->belongsTo(KbCategory::class, 'parent_id');
    }

    /**
     * Relacionamento para as Subcategorias (Nós abaixo).
     */
    public function children()
    {
        return $this->hasMany(KbCategory::class, 'parent_id');
    }

    /**
     * Uma Categoria tem vários Artigos.
     */
    public function articles()
    {
        return $this->hasMany(KbArticle::class);
    }
}