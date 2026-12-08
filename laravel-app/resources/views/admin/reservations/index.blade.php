@extends('layouts.app')

@section('title', 'Admin — Réservations')

@section('content')
<div class="container pb-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Réservations</h1>
    <span class="badge bg-primary fs-6">{{ $reservations->total() }} au total</span>
  </div>

  @if ($reservations->isEmpty())
    <div class="alert alert-info">Aucune réservation pour le moment.</div>
  @else
    <div class="card shadow-sm">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>#</th><th>Client</th><th>Contact</th><th>Hôtel</th>
              <th>Séjour</th><th class="text-end">Total estimé</th><th></th>
            </tr>
          </thead>
          <tbody>
            @foreach ($reservations as $r)
              <tr id="reservation-{{ $r->id }}">
                <td>{{ $r->id }}</td>
                <td class="fw-semibold">{{ $r->nom }}</td>
                <td>
                  <div class="small">{{ $r->email }}</div>
                  <div class="small text-muted">{{ $r->telephone }}</div>
                </td>
                <td>
                  @if ($r->hotel)
                    {{ $r->hotel->emoji }} {{ $r->hotel->nom }}
                    <span class="text-warning small">{{ $r->hotel->etoilesAffichage() }}</span>
                  @else
                    <span class="text-muted">—</span>
                  @endif
                </td>
                <td class="small">
                  {{ $r->date_arrivee->format('d/m/Y') }} → {{ $r->date_depart->format('d/m/Y') }}<br>
                  <span class="text-muted">{{ $r->nbNuits() }} nuit(s), {{ $r->nb_personnes }} pers.</span>
                </td>
                <td class="text-end fw-bold">
                  {{ $r->prixTotal() !== null ? number_format($r->prixTotal(), 0, ',', ' ') . ' DT' : '—' }}
                </td>
                <td class="text-end">
                  <form method="post" class="form-suppression"
                        action="{{ route('admin.reservations.destroy', $r) }}"
                        data-id="{{ $r->id }}">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Supprimer</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    <div class="mt-3 d-flex justify-content-center">
      {{ $reservations->links() }}
    </div>
  @endif
</div>
@endsection

@push('scripts')
<script>
  // Suppression AJAX : interception du formulaire, requête DELETE avec
  // jeton CSRF (configuré globalement via $.ajaxSetup dans le layout),
  // puis retrait animé de la ligne + notification toast.
  $(function () {
    $('.form-suppression').on('submit', function (e) {
      e.preventDefault();
      const $form = $(this);
      const id = $form.data('id');

      if (!confirm('Supprimer la réservation n° ' + id + ' ?')) return;

      $.ajax({
        url: $form.attr('action'),
        method: 'DELETE',
        dataType: 'json'
      })
      .done(function (data) {
        $('#reservation-' + id).fadeOut(300, function () { $(this).remove(); });
        showToast(data.succes, 'success');
      })
      .fail(function () {
        showToast('Échec de la suppression.', 'danger');
      });
    });
  });
</script>
@endpush
