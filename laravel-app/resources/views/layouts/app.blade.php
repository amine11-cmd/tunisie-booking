<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  {{-- Jeton CSRF exposé pour les appels AJAX jQuery (entête X-CSRF-TOKEN) --}}
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'TunisieBooking')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .hotel-visual { height: 140px; display: flex; align-items: center; justify-content: center;
                    font-size: 4rem; color: #fff; border-radius: .375rem .375rem 0 0; }
    .card.hotel { transition: transform .15s ease, box-shadow .15s ease; }
    .card.hotel:hover { transform: translateY(-4px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.15); }
    .hero { background: linear-gradient(135deg, #0d6efd, #6f42c1); color: #fff; }
    .toast-container { z-index: 1080; }
    footer a { text-decoration: none; }
    footer a:hover { text-decoration: underline; }
  </style>
  @stack('styles')
</head>
<body class="bg-light d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
  <div class="container">
    <a class="navbar-brand" href="{{ route('hotels.index') }}">🇹🇳 TunisieBooking</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <div class="navbar-nav ms-auto">
        <a class="nav-link {{ request()->routeIs('hotels.*') ? 'active' : '' }}" href="{{ route('hotels.index') }}">Hôtels</a>
        <a class="nav-link {{ request()->routeIs('reservations.create') ? 'active' : '' }}" href="{{ route('reservations.create') }}">Réserver</a>
        <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.reservations.index') }}">Admin</a>
      </div>
    </div>
  </div>
</nav>

<main class="flex-grow-1">
  @if (session('succes'))
    <div class="container">
      <div class="alert alert-success alert-dismissible fade show">
        {{ session('succes') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    </div>
  @endif

  @yield('content')
</main>

{{-- Conteneur des notifications toast (alimenté en AJAX) --}}
<div class="toast-container position-fixed bottom-0 end-0 p-3" id="toasts"></div>

<footer class="bg-dark text-light mt-5 pt-4">
  <div class="container">
    <div class="row g-4 pb-3">
      <div class="col-md-4">
        <h5>🇹🇳 TunisieBooking</h5>
        <p class="text-secondary small mb-0">
          Plateforme de réservation d'hôtels en Tunisie.<br>
          Mini-projet Laravel + MySQL + Bootstrap + jQuery.
        </p>
      </div>
      <div class="col-md-4">
        <h6 class="text-uppercase text-secondary">Liens rapides</h6>
        <ul class="list-unstyled small mb-0">
          <li><a href="{{ route('hotels.index') }}" class="text-light">Nos hôtels</a></li>
          <li><a href="{{ route('reservations.create') }}" class="text-light">Réserver un séjour</a></li>
          <li><a href="{{ route('admin.reservations.index') }}" class="text-light">Administration</a></li>
        </ul>
      </div>
      <div class="col-md-4">
        <h6 class="text-uppercase text-secondary">Contact</h6>
        <ul class="list-unstyled small mb-0 text-light">
          <li>📍 Tunis, Tunisie</li>
          <li>📞 +216 70 000 000</li>
          <li>✉️ contact@tunisiebooking.tn</li>
        </ul>
      </div>
    </div>
    <div class="border-top border-secondary py-3 text-center text-secondary small">
      &copy; {{ date('Y') }} TunisieBooking — Tous droits réservés
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Configuration globale jQuery : le jeton CSRF Laravel est envoyé
  // automatiquement dans l'entête X-CSRF-TOKEN de chaque requête AJAX.
  $.ajaxSetup({
    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
  });

  // Helper : affiche une notification toast Bootstrap
  function showToast(message, type = 'success') {
    const $toast = $(`
      <div class="toast align-items-center text-bg-${type} border-0" role="alert">
        <div class="d-flex">
          <div class="toast-body"></div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
      </div>`);
    $toast.find('.toast-body').text(message);
    $('#toasts').append($toast);
    new bootstrap.Toast($toast[0], { delay: 3500 }).show();
    $toast.on('hidden.bs.toast', () => $toast.remove());
  }
</script>
@stack('scripts')
</body>
</html>
