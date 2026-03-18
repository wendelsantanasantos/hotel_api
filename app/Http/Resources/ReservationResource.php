<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'room_id' => $this->room_id,
            'room_reservation_id' => $this->room_reservation_id,
            'customer_first_name' => $this->customer_first_name,
            'customer_last_name' => $this->customer_last_name,
            'arrival_date' => $this->arrival_date,
            'departure_date' => $this->departure_date,
            'currency_code' => $this->currency_code,
            'meal_plan' => $this->meal_plan,
            'guest_count' => $this->guest_count,
            'total_price' => $this->total_price,
            'reservation_date' => $this->reservation_date
        ];
    }
}
