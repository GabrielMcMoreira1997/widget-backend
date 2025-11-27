<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Widget extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'allowed_domains',
        'draft_config',
        'published_config',
        'appearance_settings',
        'is_active',
    ];

    /**
     * Define o casting para as colunas JSON e boolean.
     */
    protected $casts = [
        'allowed_domains' => 'json',
        'draft_config' => 'json',
        'published_config' => 'json',
        'appearance_settings' => 'json',
        'is_active' => 'boolean',
    ];

    /**
     * Gera um UUID automaticamente ao criar um novo Widget.
     */
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($widget) {
            $widget->uuid = Str::uuid();
        });
    }

    /**
     * Um Widget pertence a um Usuário.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Um Widget tem várias submissões de dados.
     */
    public function submissions()
    {
        return $this->hasMany(WidgetSubmission::class);
    }

    /**
     * Um Widget pode ter várias Categorias de Base de Conhecimento.
     */
    public function kbCategories()
    {
        return $this->hasMany(KbCategory::class);
    }
}