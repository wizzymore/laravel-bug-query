<?php

namespace App\Models;

use App\Models\Scopes\TestScope;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Model;

#[ScopedBy(TestScope::class)]
class Testing extends Model
{
    //
}
