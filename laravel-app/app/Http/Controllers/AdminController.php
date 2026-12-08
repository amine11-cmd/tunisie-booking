<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminController extends Controller
{
    /** Liste paginée de toutes les réservations */
    public function index(): View
    {
        $reservations = Reservation::query()
            ->with('hotel')
            ->latest()
            ->paginate(10);

        return view('admin.reservations.index', compact('reservations'));
    }

    /**
     * Suppression d'une réservation.
     * Répond en JSON si la requête est AJAX (jQuery), sinon redirection classique.
     */
    public function destroy(Reservation $reservation): RedirectResponse|JsonResponse
    {
        $id = $reservation->id;
        $reservation->delete();

        $message = "Réservation n° {$id} supprimée.";

        if (request()->expectsJson()) {
            return response()->json(['succes' => $message]);
        }

        return back()->with('succes', $message);
    }
}
