@extends('layouts.app')

@section('title', 'Confirmation — TunisieBooking')

@section('content')
<div class="container">
  <div class="row justify-content-center">
    <div class="col-lg-7">

      <div class="card shadow-sm border-success">
        <div class="card-body p-4">
          <div class="text-center mb-4">
            <div class="display-1 text-success">✓</div>
            <h1 class="h3">Réservation confirmée !</h1>
            <p class="text-muted">
              Référence n° {{ $reservation->id }} — enregistrée le
              {{ $reservation->created_at->format('d/m/Y à H:i') }}
            </p>
          </div>

          <table class="table table-bordered">
            <tbody>
              <tr><th class="w-40">Nom</th><td>{{ $reservation->nom }}</td></tr>
              <tr><th>Email</th><td>{{ $reservation->email }}</td></tr>
              <tr><th>Téléphone</th><td>{{ $reservation->telephone }}</td></tr>
              @if ($reservation->hotel)
                <tr>
                  <th>Hôtel</th>
                  <td>
                    {{ $reservation->hotel->emoji }} {{ $reservation->hotel->nom }}
                    <span class="text-warning">{{ $reservation->hotel->etoilesAffichage() }}</span>
                    — {{ $reservation->hotel->ville }}
                  </td>
                </tr>
              @endif
              <tr><th>Arrivée</th><td>{{ $reservation->date_arrivee->format('d/m/Y') }}</td></tr>
              <tr><th>Départ</th><td>{{ $reservation->date_depart->format('d/m/Y') }}</td></tr>
              <tr><th>Durée</th><td>{{ $reservation->nbNuits() }} nuit(s)</td></tr>
              <tr><th>Personnes</th><td>{{ $reservation->nb_personnes }}</td></tr>
              @if ($reservation->prixTotal() !== null)
                <tr class="table-success">
                  <th>Prix total estimé</th>
                  <td class="fw-bold">{{ number_format($reservation->prixTotal(), 0, ',', ' ') }} DT</td>
                </tr>
              @endif
              @if ($reservation->message)
                <tr><th>Message</th><td>{!! nl2br(e($reservation->message)) !!}</td></tr>
              @endif
            </tbody>
          </table>

          <div class="alert alert-info mb-4">
            Un récapitulatif sera envoyé à <strong>{{ $reservation->email }}</strong>.
          </div>

          <a href="{{ route('reservations.create') }}" class="btn btn-outline-primary w-100 mb-2">Nouvelle réservation</a>
          <a href="{{ route('hotels.index') }}" class="btn btn-link w-100">← Retour à l'accueil</a>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection
