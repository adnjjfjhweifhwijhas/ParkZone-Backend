<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function store(Request $request, $id)
    {
        $validated = $request->validate([
            'payment_method' => 'required|in:demo',
        ]);

        $payment = DB::transaction(function () use ($request, $id, $validated) {

            // Vérifier que la réservation appartient à l'utilisateur
            $reservation = Reservation::where('user_id', $request->user()->id)
                ->lockForUpdate()
                ->findOrFail($id);

            // Vérifier le statut de réservation
            if ($reservation->status !== 'pending') {
                throw ValidationException::withMessages([
                    'reservation' => [
                        'Cette réservation ne peut pas être payée.'
                    ]
                ]);
            }

            // Vérifier si un paiement existe déjà
            if ($reservation->payment()->exists()) {
                throw ValidationException::withMessages([
                    'payment' => [
                        'Un paiement existe déjà pour cette réservation.'
                    ]
                ]);
            }

            // Créer un paiement DEMO
            $payment = $reservation->payment()->create([
                'amount' => $reservation->total_price,
                'payment_method' => $validated['payment_method'],
                'status' => 'paid',
            ]);

            // Confirmer la réservation
            $reservation->update([
                'status' => 'confirmed',
            ]);

            return $payment;
        });

        return response()->json([
            'success' => true,
            'message' => 'Paiement DEMO effectué avec succès !',
            'data' => $payment->load('reservation'),
        ], 201);
    }
}