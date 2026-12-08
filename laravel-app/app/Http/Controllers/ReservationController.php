<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservationRequest;
use App\Models\Hotel;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReservationController extends Controller
{
    /** Formulaire de réservation, hôtel éventuellement présélectionné */
    public function create(?Hotel $hotel = null): View
    {
        $hotels = Hotel::query()->orderBy('ville')->orderBy('nom')->get();

        return view('reservations.create', [
            'hotels'       => $hotels,
            'hotelChoisi'  => ($hotel && $hotel->exists) ? $hotel : null,
        ]);
    }

    /** Enregistrement en base puis redirection vers la confirmation (PRG) */
    public function store(StoreReservationRequest $request): RedirectResponse
    {
        $reservation = Reservation::create($request->validated());

        return redirect()
            ->route('reservations.confirmation', $reservation)
            ->with('succes', 'Votre réservation a bien été enregistrée.');
    }

    /** Page de confirmation */
    public function confirmation(Reservation $reservation): View
    {
        $reservation->load('hotel');

        return view('reservations.confirmation', compact('reservation'));
    }
}
