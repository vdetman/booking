<?php

namespace App\Http\Api\Resources\Bookings;

use Illuminate\Http\Resources\Json\ResourceCollection;
use OpenApi\Attributes as OA;

#[OA\Schema(
    type: "array",
    items: new OA\Items(ref: RBooking::class)
)]
class RBookingCollection extends ResourceCollection
{
    public $collects = RBooking::class;
}
