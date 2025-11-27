<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WidgetSubmission extends Model
{
    protected $fillable = [
        'widget_id',
        'payload',
        'metadata',
        'status',
        'integration_logs',
    ];

    /**
     * Define o casting para as colunas JSON.
     */
    protected $casts = [
        'payload' => 'json',
        'metadata' => 'json',
        'integration_logs' => 'json',
    ];

    /**
     * Uma submissão pertence a um Widget.
     */
    public function widget()
    {
        return $this->belongsTo(Widget::class);
    }
}