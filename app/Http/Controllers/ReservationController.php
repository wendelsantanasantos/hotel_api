<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Http\Controllers\Controller;
use App\Http\Resources\ReservationResource;
use Illuminate\Http\Request;

class ReservationController extends Controller
{

    //funçoes auxiliares para validação do post

    private function validateRequest(Request $request)
    {

        return $request->validate([
            'id' => 'sometimes|unique:reservations,id',
            'room_id' => 'required|exists:rooms,id',
            'room_reservation_id' => 'required|integer',
            'customer_first_name' => 'required|string|max:255',
            'customer_last_name' => 'required|string|max:255',
            'arrival_date' => 'required|date',
            'departure_date' => 'required|date|after:arrival_date',
            'currency_code' => 'required|string|max:3',
            'meal_plan' => 'required|in:Breakfast included,Lunch included,Dinner included,All inclusive,No meals',
            'guest_count' => 'required|integer|min:0',
            'total_price' => 'required|numeric|min:0',
        ]);
    }

    private function validateUpdateRequest(Request $request)
    {
        return $request->validate([
            'id' => 'sometimes|unique:reservations,id',
            'room_id' => 'sometimes|exists:rooms,id',
            'room_reservation_id' => 'sometimes|integer',
            'customer_first_name' => 'sometimes|string|max:255',
            'customer_last_name' => 'sometimes|string|max:255',
            'arrival_date' => 'sometimes|date',
            'departure_date' => 'sometimes|date|after:arrival_date',
            'currency_code' => 'sometimes|string|max:3',
            'meal_plan' => 'sometimes|in:Breakfast included,Lunch included,Dinner included,All inclusive,No meals',
            'guest_count' => 'sometimes|integer|min:0',
            'total_price' => 'sometimes|numeric|min:0',
        ]);
    }
    /**
     
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(
            ReservationResource::collection(Reservation::all()),
            200
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validateRequest($request);
        $data['reservation_date'] = now()->format('Y-m-d H:i:s');
        $arrivalDate = $data['arrival_date'];
        $departureDate = $data['departure_date'];

        $isAvailable = Reservation::where('room_id', $data['room_id'])
            ->where(function ($query) use ($arrivalDate, $departureDate) {
                $query->whereBetween('arrival_date', [$arrivalDate, $departureDate])
                    ->orWhereBetween('departure_date', [$arrivalDate, $departureDate])
                    ->orWhere(function ($query) use ($arrivalDate, $departureDate) {
                        $query->where('arrival_date', '<=', $arrivalDate)
                            ->where('departure_date', '>=', $departureDate);
                    });
            })
            ->doesntExist();

        if (!$isAvailable) {
            return response()->json(['error' => 'Room is not available'], 409);
        }

        $reservation = Reservation::create($data);

        return response()->json(
            new ReservationResource($reservation),
            201
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(Reservation $reservation)
    {
        return response()->json(
            new ReservationResource($reservation),
            200
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Reservation $reservation)
    {
        $data = $this->validateUpdateRequest($request);
        $reservation->update($data);
        $reservation->refresh();

        return response()->json(
            new ReservationResource($reservation),
            200
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reservation $reservation)
    {
        $reservation->delete();
        return response()->noContent(204);
    }
}
