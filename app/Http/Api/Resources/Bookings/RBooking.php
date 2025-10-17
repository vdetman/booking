<?php

namespace App\Http\Api\Resources\Bookings;

use App\Http\Api\Resources\Guides\RGuide;
use App\Modules\Bookings\Models\Booking;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    properties: [
        new OA\Property(property: "id", type: "integer", example: 1),
        new OA\Property(property: "tour_name", type: "string", example: "Охота на медведя"),
        new OA\Property(property: "hunter_name", type: "string", example: "Иван Петров"),
        new OA\Property(property: "guide_id", type: "integer", example: 1),
        new OA\Property(property: "date", type: "string", format: "date", example: "2025-11-15"),
        new OA\Property(property: "participants_count", type: "integer", example: 3),
        new OA\Property(property: "guide", properties: [
            new OA\Property(property: "id", type: "integer", example: 1),
            new OA\Property(property: "name", type: "string", example: "Сергей Иванов"),
            new OA\Property(property: "experience_years", type: "integer", example: 5),
            new OA\Property(property: "is_active", type: "boolean", example: true),
        ], type: "object"),
    ]
)]
class RBooking extends JsonResource
{
    public function __construct(Booking $resource)
    {
        parent::__construct($resource);
    }

    public function toArray($request): array
    {
        /** @var Booking $booking */
        $booking = $this->resource;

        return [
            'id' => $booking->id,
            'tour_name' => $booking->tour_name,
            'hunter_name' => $booking->hunter_name,
            'guide_id' => $booking->guide_id,
            'date' => $booking->date->format('Y-m-d'),
            'participants_count' => $booking->participants_count,
            'guide' => $booking->guide ? new RGuide($booking->guide) : null,
        ];
    }
}
