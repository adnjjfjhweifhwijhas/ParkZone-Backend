<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Parking;

class ParkingPlaceController extends Controller
{
    public function index(Parking $parking)
    {
        $places = $parking->places()
            ->select('id', 'parking_id', 'place_number', 'status')
            ->where('status', 'available')
            ->orderBy('place_number')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Liste des places disponibles',
            'data' => $places
        ]);
    }
}