<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Backpack\CRUD\app\Models\Traits\CrudTrait;


class ItineraryItem extends Model
{
    use CrudTrait;
    protected $fillable = [
        'itinerary_id','destination_id','day_number','visit_date','activity','notes','estimated_cost_npr'
    ];
    protected function casts(): array {
        return ['visit_date' => 'date', 'estimated_cost_npr' => 'decimal:2'];
    }
    public function itinerary(): BelongsTo { return $this->belongsTo(Itinerary::class); }
    public function destination(): BelongsTo { return $this->belongsTo(Destination::class); }
}
