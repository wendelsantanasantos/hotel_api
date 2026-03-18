<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Http\Controllers\Controller;
use App\Http\Resources\HotelResource;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    //funçoes auxiliares para validação do post e update
    private function validateRequest(Request $request){
        return $request->validate([
            'id' => 'sometimes|unique:hotels,id',
            'name' => 'required|string|max:255',
        ]);
    }

    private function validateUpdateRequest(Request $request){
        return $request->validate([
            'id' => 'sometimes|unique:hotels,id',
            'name' => 'sometimes|string|max:255',
        ]);
    }

    /*
     * Display a listing of the resource.
     */
    public function index()
    {
    return response()->json(
        HotelResource::collection(Hotel::all()),200
    );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $hotel = Hotel::create($this->validateRequest($request));
        return response()->json(
            new HotelResource($hotel),201
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(Hotel $hotel)
    {
        return response()->json(
            new HotelResource($hotel),200
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Hotel $hotel)
    {
        $hotel->update(($this->validateUpdateRequest($request)));
        $hotel->refresh();
        return response()->json(
            new HotelResource($hotel),200
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Hotel $hotel)
    {
        $hotel->delete();
        return response()->noContent(204);
    }
}
