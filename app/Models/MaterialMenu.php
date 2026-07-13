<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialMenu extends Model
{
    protected $table = 'material_menu';

    protected $guarded = [];

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }
}