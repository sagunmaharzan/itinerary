<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Backpack\CRUD\app\Models\Traits\CrudTrait;


class Booking extends Model
{
    use CrudTrait;
    protected $fillable = [
        'user_id','itinerary_id','booking_code','travellers','total_amount_npr','status','special_request'
    ];
    protected function casts(): array { return ['total_amount_npr' => 'decimal:2']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function itinerary(): BelongsTo { return $this->belongsTo(Itinerary::class); }
}
