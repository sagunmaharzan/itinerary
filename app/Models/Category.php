<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use CrudTrait;

    protected $fillable = ['name', 'slug', 'description'];

    public function destinations(): HasMany { return $this->hasMany(Destination::class); }
}
