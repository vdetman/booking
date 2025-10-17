<?php

namespace App\Modules\Bookings\Models;

use App\Modules\Bookings\Models\Factories\BookingFactory;
use App\Modules\Guides\Models\Guide;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $tour_name
 * @property string $hunter_name
 * @property int $guide_id
 * @property Carbon $date
 * @property int $participants_count
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property-read Guide $guide
 */
class Booking extends Model
{
    use HasFactory;

    protected $table = 'bookings';

    protected $casts = [
        'date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function guide(): BelongsTo
    {
        return $this->belongsTo(Guide::class);
    }

    protected static function newFactory(): BookingFactory
    {
        return BookingFactory::new();
    }
}
