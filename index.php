<?php
// Page d'accueil — catalogue des hôtels
declare(strict_types=1);

require __DIR__ . '/config.php';

$hotels = [];
$erreurBdd = false;
try {
    $pdo = getPdo();
    $hotels = $pdo->query('SELECT * FROM hotels ORDER BY ville, etoiles DESC')->fetchAll();
} catch (PDOException $e) {
    $erreurBdd = true;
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
  <title>TunisieBooking — Nos hôtels</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .hotel-visual { height: 140px; display: flex; align-items: center; justify-content: center;
                    font-size: 4rem; color: #fff; border-radius: .375rem .375rem 0 0; }
    .card.hotel { transition: transform .15s ease, box-shadow .15s ease; }
    .card.hotel:hover { transform: translateY(-4px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.15); }
    .hero { background: linear-gradient(135deg, #0d6efd, #6f42c1); color: #fff; }
  </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="index.php">🇹🇳 TunisieBooking</a>
    <div class="navbar-nav">
      <a class="nav-link active" href="index.php">Hôtels</a>
      <a class="nav-link" href="reserver.php">Réserver</a>
    </div>
  </div>
</nav>

<header class="hero py-5 mb-4">
  <div class="container text-center">
    <h1 class="display-5 fw-bold">Séjournez en Tunisie</h1>
    <p class="lead mb-0">Les meilleurs hôtels de Tunis à Tozeur, réservation en 2 minutes.</p>
  </div>
</header>

<div class="container pb-5">

  <?php if ($erreurBdd): ?>
    <div class="alert alert-danger">Impossible de charger les hôtels (erreur base de données).</div>
  <?php elseif (!$hotels): ?>
    <div class="alert alert-info">Aucun hôtel disponible pour le moment.</div>
  <?php else: ?>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
      <?php foreach ($hotels as $h): ?>
        <div class="col">
          <div class="card hotel h-100 shadow-sm">
            <div class="hotel-visual" style="background: <?= e($h['couleur']) ?>">
              <?= $h['emoji'] ?>
            </div>
            <div class="card-body d-flex flex-column">
              <div class="d-flex justify-content-between align-items-start mb-1">
                <h2 class="h5 card-title mb-0"><?= e($h['nom']) ?></h2>
                <span class="text-warning" title="<?= (int)$h['etoiles'] ?> étoiles">
                  <?= str_repeat('★', (int)$h['etoiles']) . str_repeat('☆', 5 - (int)$h['etoiles']) ?>
                </span>
              </div>
              <p class="text-muted small mb-2">📍 <?= e($h['ville']) ?></p>
              <p class="card-text flex-grow-1"><?= e($h['description']) ?></p>
              <div class="d-flex justify-content-between align-items-center mt-2">
                <span class="fw-bold text-primary fs-5">
                  <?= number_format((float)$h['prix_nuit'], 0, ',', ' ') ?> DT
                  <small class="text-muted fw-normal fs-6">/ nuit</small>
                </span>
                <a href="reserver.php?hotel_id=<?= (int)$h['id'] ?>" class="btn btn-primary">
                  Réserver
                </a>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

</div>

<footer class="text-center text-muted py-4 border-top">
  <small>TunisieBooking — mini-projet PHP + MySQL + Bootstrap</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
