<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Parking;
use App\Models\ParkingPlace;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller
{
public function index(Request $request)
{
    $reservations = Reservation::with([
        'parking:id,name,address,city,latitude,longitude',
        'parkingPlace:id,parking_id,place_number',
    ])
    ->where('user_id', $request->user()->id)
    ->latest()
    ->get();

    return response()->json([
        'success' => true,
        'message' => 'Mes réservations',
        'data' => $reservations,
    ]);
}
    public function store(Request $request)
    {
        $validated = $request->validate([
            'parking_id' => 'required|exists:parkings,id',
            'parking_place_id' => 'required|exists:parking_places,id',
            'start_time' => 'required|date|after:now',
            'end_time' => 'required|date|after:start_time',
        ]);

        $reservation = DB::transaction(function () use ($request, $validated) {

            $place = ParkingPlace::where(
                'id',
                $validated['parking_place_id']
            )->lockForUpdate()->firstOrFail();

            if ($place->parking_id != $validated['parking_id']) {
                throw ValidationException::withMessages([
                    'parking_place_id' => [
                        'Cette place ne correspond pas au parking choisi.'
                    ]
                ]);
            }

            if ($place->status !== 'available') {
                throw ValidationException::withMessages([
                    'parking_place_id' => [
                        'Cette place n’est pas disponible.'
                    ]
                ]);
            }

            $conflict = Reservation::where(
                'parking_place_id',
                $place->id
            )
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('start_time', '<', $validated['end_time'])
            ->where('end_time', '>', $validated['start_time'])
            ->exists();

            if ($conflict) {
                throw ValidationException::withMessages([
                    'parking_place_id' => [
                        'Cette place est déjà réservée pendant cette période.'
                    ]
                ]);
            }

            $parking = Parking::findOrFail($validated['parking_id']);

            $start = strtotime($validated['start_time']);
            $end = strtotime($validated['end_time']);

            $durationHours = ($end - $start) / 3600;

            $totalPrice = $durationHours * $parking->price_per_hour;

            return Reservation::create([
                'user_id' => $request->user()->id,
                'parking_id' => $parking->id,
                'parking_place_id' => $place->id,
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'status' => 'pending',
                'total_price' => round($totalPrice, 2),
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Réservation créée avec succès !',
            'data' => $reservation->load([
                'parking',
                'parkingPlace'
            ])
        ], 201);
    }
}