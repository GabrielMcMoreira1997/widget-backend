<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Integration extends Model
{
    protected $fillable = [
        'user_id',
        'provider',
        'name',
        'credentials',
        'is_active',
    ];

    /**
     * Criptografa o campo 'credentials' no banco de dados.
     * O Laravel faz a descriptografia automaticamente ao ler.
     */
    protected $casts = [
        'credentials' => 'encrypted:json', // Usa criptografia e trata como JSON
        'is_active' => 'boolean',
    ];

    /**
     * Uma integração pertence a um Usuário.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}