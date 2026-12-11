<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\softDeletes;

#[Fillable(['code', 'name'])]
class Province extends Model
{
    use softDeletes;
}
