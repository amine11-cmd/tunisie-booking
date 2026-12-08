@extends('layouts.app')

@section('title', 'Réserver — TunisieBooking')

@section('content')
<div class="container">
  <div class="row justify-content-center">
    <div class="col-lg-7">

      <div class="card shadow-sm">
        <div class="card-body p-4">
          <h1 class="h3 mb-1">Réserver votre séjour</h1>
          <p class="text-muted mb-4">Remplissez le formulaire, confirmation immédiate.</p>

          @if ($errors->any())
            <div class="alert alert-danger">
              <strong>Merci de corriger :</strong>
              <ul class="mb-0">
                @foreach ($errors->all() as $erreur)
                  <li>{{ $erreur }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form action="{{ route('reservations.store') }}" method="post" novalidate>
            @csrf

            <div class="row g-3">
              <div class="col-md-6">
                <label for="nom" class="form-label">Nom complet *</label>
                <input type="text" class="form-control @error('nom') is-invalid @enderror"
                       id="nom" name="nom" value="{{ old('nom') }}" required maxlength="100">
              </div>
              <div class="col-md-6">
                <label for="email" class="form-label">Email *</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror"
                       id="email" name="email" value="{{ old('email') }}" required maxlength="150">
              </div>
              <div class="col-md-6">
                <label for="telephone" class="form-label">Téléphone *</label>
                <input type="tel" class="form-control @error('telephone') is-invalid @enderror"
                       id="telephone" name="telephone" value="{{ old('telephone') }}" required maxlength="30">
              </div>
              <div class="col-md-6">
                <label for="hotel_id" class="form-label">Hôtel *</label>
                <select class="form-select @error('hotel_id') is-invalid @enderror" id="hotel_id" name="hotel_id" required>
                  <option value="">— Choisir —</option>
                  @foreach ($hotels as $hotel)
                    <option value="{{ $hotel->id }}" data-prix="{{ (float) $hotel->prix_nuit }}"
                      @selected((string) $hotel->id === old('hotel_id', $hotelChoisi?->id ? (string) $hotelChoisi->id : ''))>
                      {{ $hotel->emoji }} {{ $hotel->nom }} — {{ $hotel->ville }}
                      ({{ number_format((float) $hotel->prix_nuit, 0, ',', ' ') }} DT/nuit)
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6">
                <label for="date_arrivee" class="form-label">Date d'arrivée *</label>
                <input type="date" class="form-control @error('date_arrivee') is-invalid @enderror"
                       id="date_arrivee" name="date_arrivee" value="{{ old('date_arrivee') }}" required>
              </div>
              <div class="col-md-6">
                <label for="date_depart" class="form-label">Date de départ *</label>
                <input type="date" class="form-control @error('date_depart') is-invalid @enderror"
                       id="date_depart" name="date_depart" value="{{ old('date_depart') }}" required>
              </div>
              <div class="col-md-6">
                <label for="nb_personnes" class="form-label">Nombre de personnes *</label>
                <input type="number" class="form-control @error('nb_personnes') is-invalid @enderror"
                       id="nb_personnes" name="nb_personnes" value="{{ old('nb_personnes', 2) }}" min="1" max="20" required>
              </div>
              <div class="col-12">
                <label for="message" class="form-label">Message (optionnel)</label>
                <textarea class="form-control @error('message') is-invalid @enderror"
                          id="message" name="message" rows="3" maxlength="1000">{{ old('message') }}</textarea>
              </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100 mt-4">
              Confirmer la réservation
            </button>
          </form>

        </div>
      </div>

    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  $(function () {
    const $arrivee = $('#date_arrivee');
    const $depart  = $('#date_depart');

    // Dates minimales dynamiques : arrivée >= aujourd'hui, départ > arrivée
    const aujourdhui = new Date().toISOString().slice(0, 10);
    $arrivee.attr('min', aujourdhui);

    function majMinDepart() {
      if ($arrivee.val()) {
        const lendemain = new Date($arrivee.val());
        lendemain.setDate(lendemain.getDate() + 1);
        $depart.attr('min', lendemain.toISOString().slice(0, 10));
      }
    }

    $arrivee.on('change', majMinDepart);
    majMinDepart();
  });
</script>
@endpush
