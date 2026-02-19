<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    protected $guarded = [];

// Accessor and Mutator for name attribute
public function name(): Attribute
{
    return Attribute::make(
        get: fn($value) => ucwords($value),
        set: fn($value) => strtolower($value)
    );
}


}
