<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Destination extends Model
{
    use CrudTrait;
    protected $fillable = [
        'category_id','name','slug','location','district','image','description',
        'estimated_cost','best_time','is_featured','is_active','plans'
    ];
    protected function casts(): array {
        return ['estimated_cost' => 'decimal:2', 'is_featured' => 'boolean', 'is_active' => 'boolean'];
    }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function itineraryItems(): HasMany { return $this->hasMany(ItineraryItem::class); }
}
