<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Testing2 extends Model
{
    public function testing(): HasMany
    {
        return $this->hasMany(Testing::class);
    }
}
