<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HotelController extends Controller
{
    /** Page d'accueil : catalogue des hôtels avec filtre ville/étoiles */
    public function index(Request $request): View
    {
        $query = Hotel::query();

        if ($request->filled('ville')) {
            $query->where('ville', $request->string('ville'));
        }
        if ($request->filled('etoiles')) {
            $query->where('etoiles', '>=', $request->integer('etoiles'));
        }
        if ($request->filled('prix_max')) {
            $query->where('prix_nuit', '<=', $request->integer('prix_max'));
        }

        $hotels = $query->orderBy('etoiles', 'desc')->orderBy('prix_nuit')->paginate(9)->withQueryString();
        $villes = Hotel::query()->distinct()->orderBy('ville')->pluck('ville');

        return view('hotels.index', compact('hotels', 'villes'));
    }

    /** Mini-API JSON : recherche d'hôtels par nom ou ville (?q=...) */
    public function search(Request $request): JsonResponse
    {
        $q = trim($request->string('q')->toString());

        $hotels = Hotel::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where('nom', 'like', "%{$q}%")
                      ->orWhere('ville', 'like', "%{$q}%");
            })
            ->orderBy('etoiles', 'desc')
            ->limit(9)
            ->get()
            ->map(fn (Hotel $h) => [
                'id'        => $h->id,
                'nom'       => $h->nom,
                'ville'     => $h->ville,
                'etoiles'   => $h->etoilesAffichage(),
                'prix_nuit' => number_format((float) $h->prix_nuit, 0, ',', ' '),
                'emoji'     => $h->emoji,
                'couleur'   => $h->couleur,
                'photo'     => $h->photoUrl(),
                'url'       => route('reservations.create', $h),
            ]);

        return response()->json($hotels);
    }
}
