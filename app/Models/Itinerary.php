<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Backpack\CRUD\app\Models\Traits\CrudTrait;


class Itinerary extends Model
{
    use CrudTrait;
    protected $fillable = [
        'user_id','title','description','start_date','end_date','travellers',
        'status','estimated_total_npr'
    ];
    protected function casts(): array {
        return ['start_date' => 'date', 'end_date' => 'date', 'estimated_total_npr' => 'decimal:2'];
    }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function items(): HasMany { return $this->hasMany(ItineraryItem::class)->orderBy('day_number'); }
    public function bookings(): HasMany { return $this->hasMany(Booking::class); }
    public function recalculateTotal(): void {
        $this->estimated_total_npr = $this->items()->sum('estimated_cost_npr');
        $this->save();
    }
}
