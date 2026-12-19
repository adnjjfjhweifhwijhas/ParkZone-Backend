<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Parking;

class ParkingController extends Controller
{
    // Afficher tous les parkings
    public function index()
    {
        $parkings = Parking::select([
            'id',
            'name',
            'address',
            'city',
            'total_places',
            'available_places',
            'price_per_hour',
            'image'
        ])->get();

        $parkings->transform(function ($parking) {

            $parking->image_url = $parking->image
                ? asset('storage/' . $parking->image)
                : null;

            return $parking;
        });

        return response()->json([
            'success' => true,
            'message' => 'Liste des parkings',
            'data' => $parkings
        ]);
    }
}