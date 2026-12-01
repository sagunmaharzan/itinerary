<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Backpack\CRUD\app\Models\Traits\CrudTrait;


class TourPackage extends Model
{
    use CrudTrait;
    protected $fillable = ['title','slug','description','duration_days','price_npr','image','is_active'];
    protected function casts(): array {
        return ['price_npr' => 'decimal:2', 'is_active' => 'boolean'];
    }
}
