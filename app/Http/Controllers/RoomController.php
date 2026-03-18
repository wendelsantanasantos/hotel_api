<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Http\Controllers\Controller;
use App\Http\Resources\RoomResource;
use Illuminate\Http\Request;

class RoomController extends Controller
{

//funçoes auxiliares para validação do post e update
    private function validateRequest(Request $request)
    {
    return $request->validate([
        'id' => 'sometimes|unique:rooms,id',
        'hotel_id' => 'required|exists:hotels,id',
        'name' => 'required|string|max:255',
        'inventory_count' => 'required|integer|min:0',
    ]);
    }

    private function validateUpdateRequest(Request $request)
    {
        return $request->validate([
            'id' => 'sometimes|unique:rooms,id',
            'hotel_id' => 'sometimes|exists:hotels,id',
            'name' => 'sometimes|string|max:255',
            'inventory_count' => 'sometimes|integer|min:0',
        ]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(
            RoomResource::collection(Room::all()),200
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $room = Room::create($this->validateRequest($request));
        return response()->json(
            new RoomResource($room),201
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(Room $room)
    {
        return response()->json(
            new RoomResource($room),200
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Room $room)
    {
        $room->update(($this->validateUpdateRequest($request)));
        $room->refresh();
        return response()->json(
            new RoomResource($room),200
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Room $room)
    {
        $room->delete();
        return response()->noContent(204);
    }
}
