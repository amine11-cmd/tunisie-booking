<?php
// Page de confirmation — affiche la réservation enregistrée
declare(strict_types=1);

require __DIR__ . '/config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$reservation = null;

if ($id) {
    try {
        $pdo = getPdo();
        $stmt = $pdo->prepare(
            'SELECT r.*, h.nom AS hotel_nom, h.etoiles AS hotel_etoiles
             FROM reservations r
             LEFT JOIN hotels h ON h.id = r.hotel_id
             WHERE r.id = :id'
        );
        $stmt->execute([':id' => $id]);
        $reservation = $stmt->fetch() ?: null;
    } catch (PDOException $e) {
        $reservation = null;
    }
}

function e(?string $v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Confirmation — TunisieBooking</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary mb-4">
  <div class="container">
    <span class="navbar-brand mb-0 h1">🇹🇳 TunisieBooking</span>
  </div>
</nav>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-lg-7">

      <?php if ($reservation): ?>
        <div class="card shadow-sm border-success">
          <div class="card-body p-4">
            <div class="text-center mb-4">
              <div class="display-1 text-success">✓</div>
              <h1 class="h3">Réservation confirmée !</h1>
              <p class="text-muted">Référence n° <?= (int)$reservation['id'] ?> — enregistrée le
                <?= e(date('d/m/Y à H:i', strtotime($reservation['created_at']))) ?></p>
            </div>

            <table class="table table-bordered">
              <tbody>
                <tr><th class="w-40">Nom</th><td><?= e($reservation['nom']) ?></td></tr>
                <tr><th>Email</th><td><?= e($reservation['email']) ?></td></tr>
                <tr><th>Téléphone</th><td><?= e($reservation['telephone']) ?></td></tr>
                <tr><th>Destination</th><td><?= e($reservation['destination']) ?></td></tr>
                <?php if (!empty($reservation['hotel_nom'])): ?>
                  <tr><th>Hôtel</th><td><?= e($reservation['hotel_nom']) ?>
                    <span class="text-warning"><?= str_repeat('★', (int)$reservation['hotel_etoiles']) ?></span></td></tr>
                <?php endif; ?>
                <tr><th>Arrivée</th><td><?= e(date('d/m/Y', strtotime($reservation['date_arrivee']))) ?></td></tr>
                <tr><th>Départ</th><td><?= e(date('d/m/Y', strtotime($reservation['date_depart']))) ?></td></tr>
                <tr><th>Personnes</th><td><?= (int)$reservation['nb_personnes'] ?></td></tr>
                <?php if (!empty($reservation['message'])): ?>
                  <tr><th>Message</th><td><?= nl2br(e($reservation['message'])) ?></td></tr>
                <?php endif; ?>
              </tbody>
            </table>

            <div class="alert alert-info mb-4">
              Un récapitulatif sera envoyé à <strong><?= e($reservation['email']) ?></strong>.
            </div>

            <a href="reserver.php" class="btn btn-outline-primary w-100 mb-2">Nouvelle réservation</a>
            <a href="index.php" class="btn btn-link w-100">← Retour à l'accueil</a>
          </div>
        </div>

      <?php else: ?>
        <div class="alert alert-warning">
          <h1 class="h4">Réservation introuvable</h1>
          <p class="mb-3">Aucune réservation ne correspond à cette référence.</p>
          <a href="reserver.php" class="btn btn-primary">Retour au formulaire</a>
        </div>
      <?php endif; ?>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
