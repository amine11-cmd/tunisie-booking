@extends('layouts.app')

@section('title', 'Nos hôtels — TunisieBooking')

@section('content')
<header class="hero py-5 mb-4">
  <div class="container text-center position-relative">
    <h1 class="display-4 fw-bold">Séjournez en Tunisie</h1>
    <p class="lead mb-4">Les meilleurs hôtels de Tunis à Tozeur, réservation en 2 minutes.</p>
    <div class="row justify-content-center">
      <div class="col-11 col-md-7 col-lg-6">
        <input type="search" id="recherche-live" class="form-control form-control-lg shadow"
               placeholder="🔍 Recherche instantanée : nom ou ville…" autocomplete="off">
      </div>
    </div>
  </div>
</header>

<div class="container pb-4">

  {{-- Filtres --}}
  <form method="get" action="{{ route('hotels.index') }}" class="card shadow-sm mb-4">
    <div class="card-body row g-3 align-items-end">
      <div class="col-12 col-md-4">
        <label class="form-label" for="ville">Ville</label>
        <select class="form-select" id="ville" name="ville">
          <option value="">Toutes</option>
          @foreach ($villes as $v)
            <option value="{{ $v }}" @selected(request('ville') === $v)>{{ $v }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-6 col-md-3">
        <label class="form-label" for="etoiles">Étoiles min.</label>
        <select class="form-select" id="etoiles" name="etoiles">
          <option value="">Toutes</option>
          @for ($i = 5; $i >= 3; $i--)
            <option value="{{ $i }}" @selected((string) $i === request('etoiles'))>{{ $i }}★ et plus</option>
          @endfor
        </select>
      </div>
      <div class="col-6 col-md-3">
        <label class="form-label" for="prix_max">Prix max / nuit (DT)</label>
        <input type="number" class="form-control" id="prix_max" name="prix_max"
               value="{{ request('prix_max') }}" min="0" placeholder="Ex : 200">
      </div>
      <div class="col-12 col-md-2 d-grid">
        <button class="btn btn-outline-primary">Filtrer</button>
      </div>
    </div>
  </form>

  {{-- Résultats de la recherche AJAX (remplace le catalogue pendant la saisie) --}}
  <div id="resultats-recherche" class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4 d-none"></div>

  {{-- Catalogue (rendu serveur) --}}
  <div id="catalogue-serveur">
    @if ($hotels->isEmpty())
      <div class="alert alert-info">Aucun hôtel ne correspond à ces critères.</div>
    @else
      <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
        @foreach ($hotels as $hotel)
          <div class="col carte-animee">
            <div class="card hotel h-100 shadow-sm">
              <div class="hotel-photo">
                @if ($hotel->photoUrl())
                  <img src="{{ $hotel->photoUrl() }}" alt="{{ $hotel->nom }}" loading="lazy">
                @else
                  <div class="hotel-visual" style="background: {{ $hotel->couleur }}">{{ $hotel->emoji }}</div>
                @endif
                @if ($hotel->etoiles >= 5)
                  <span class="badge coup-coeur">💎 Coup de cœur</span>
                @endif
              </div>
              <div class="card-body d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start mb-1">
                  <h2 class="h5 card-title mb-0">{{ $hotel->nom }}</h2>
                  <span class="text-warning">{{ $hotel->etoilesAffichage() }}</span>
                </div>
                <p class="text-muted small mb-2">📍 {{ $hotel->ville }}</p>
                <p class="card-text flex-grow-1">{{ $hotel->description }}</p>
                <div class="d-flex justify-content-between align-items-center mt-2">
                  <span class="fw-bold text-primary fs-5">
                    {{ number_format((float) $hotel->prix_nuit, 0, ',', ' ') }} DT
                    <small class="text-muted fw-normal fs-6">/ nuit</small>
                  </span>
                  <a href="{{ route('reservations.create', $hotel) }}" class="btn btn-primary">Réserver</a>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      <div class="mt-4 d-flex justify-content-center">
        {{ $hotels->links() }}
      </div>
    @endif
  </div>
</div>
@endsection

@push('styles')
<style>
  .hero {
    background:
      linear-gradient(135deg, rgba(13,110,253,.82), rgba(111,66,193,.78)),
      url('{{ asset('images/hotels/hero.jpg') }}') center / cover no-repeat;
  }
  .hotel-photo { position: relative; overflow: hidden; border-radius: .375rem .375rem 0 0; }
  .hotel-photo img {
    width: 100%; height: 180px; object-fit: cover;
    transition: transform .35s ease;
  }
  .card.hotel:hover .hotel-photo img { transform: scale(1.06); }
  .coup-coeur {
    position: absolute; top: .6rem; left: .6rem;
    background: rgba(255,193,7,.92); color: #3d3005;
    font-size: .78rem; font-weight: 600;
  }
  .carte-animee { opacity: 0; transform: translateY(14px); transition: opacity .4s ease, transform .4s ease; }
  .carte-animee.visible { opacity: 1; transform: translateY(0); }
</style>
@endpush

@push('scripts')
<script>
  $(function () {
    // Apparition en cascade des cartes (touche visuelle)
    $('.carte-animee').each(function (i) {
      const $c = $(this);
      setTimeout(() => $c.addClass('visible'), 90 * i);
    });

    let timer = null;

    function carteHotel(h) {
      const esc = (s) => $('<span>').text(s).html();
      const visuel = h.photo
        ? `<img src="${esc(h.photo)}" alt="${esc(h.nom)}" loading="lazy">`
        : `<div class="hotel-visual" style="background:${esc(h.couleur)}">${esc(h.emoji)}</div>`;
      return `
        <div class="col">
          <div class="card hotel h-100 shadow-sm">
            <div class="hotel-photo">${visuel}</div>
            <div class="card-body d-flex flex-column">
              <div class="d-flex justify-content-between align-items-start mb-1">
                <h2 class="h5 card-title mb-0">${esc(h.nom)}</h2>
                <span class="text-warning">${esc(h.etoiles)}</span>
              </div>
              <p class="text-muted small mb-2">📍 ${esc(h.ville)}</p>
              <div class="d-flex justify-content-between align-items-center mt-auto">
                <span class="fw-bold text-primary fs-5">${esc(h.prix_nuit)} DT
                  <small class="text-muted fw-normal fs-6">/ nuit</small></span>
                <a href="${esc(h.url)}" class="btn btn-primary">Réserver</a>
              </div>
            </div>
          </div>
        </div>`;
    }

    // Recherche instantanée : AJAX GET /api/hotels avec anti-rebond
    $('#recherche-live').on('input', function () {
      clearTimeout(timer);
      const q = $(this).val().trim();

      if (q.length === 0) {
        $('#resultats-recherche').addClass('d-none').empty();
        $('#catalogue-serveur').removeClass('d-none');
        return;
      }

      timer = setTimeout(function () {
        $.getJSON('{{ route('api.hotels') }}', { q: q })
          .done(function (hotels) {
            const $zone = $('#resultats-recherche').empty();
            if (hotels.length === 0) {
              $zone.html('<div class="col"><div class="alert alert-info mb-0">Aucun hôtel trouvé pour « ' +
                $('<span>').text(q).html() + ' ».</div></div>');
            } else {
              hotels.forEach((h) => $zone.append(carteHotel(h)));
            }
            $('#catalogue-serveur').addClass('d-none');
            $zone.removeClass('d-none');
          })
          .fail(function () {
            showToast('Erreur lors de la recherche.', 'danger');
          });
      }, 250);
    });
  });
</script>
@endpush
