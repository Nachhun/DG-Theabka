<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvitationTemplate extends Model
{
    use SoftDeletes;

    protected $table = 'templates';

    protected $fillable = [
        'name',
        'slug',
        'category',
        'layout_key',
        'description',
        'ui_config',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'ui_config' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function events(): HasMany
    {
        return $this->hasMany(InvitationEvent::class, 'template_id');
    }
}
