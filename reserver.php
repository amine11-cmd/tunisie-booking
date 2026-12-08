<?php
// Page du formulaire de réservation (avec présélection d'hôtel via ?hotel_id=)
declare(strict_types=1);

require __DIR__ . '/config.php';

$destinations = ['Tunis', 'Sousse', 'Hammamet', 'Djerba', 'Monastir', 'Tozeur'];

// Hôtel présélectionné depuis la page d'accueil
$hotelId = filter_input(INPUT_GET, 'hotel_id', FILTER_VALIDATE_INT);
$hotelChoisi = null;
if ($hotelId) {
    try {
        $stmt = getPdo()->prepare('SELECT * FROM hotels WHERE id = :id');
        $stmt->execute([':id' => $hotelId]);
        $hotelChoisi = $stmt->fetch() ?: null;
    } catch (PDOException $e) {
        $hotelChoisi = null;
    }
}

// Reprise des erreurs après validation (PRG : retour depuis reservation.php)
session_start();
$erreurs = $_SESSION['erreurs'] ?? [];
$old     = $_SESSION['old'] ?? [];
unset($_SESSION['erreurs'], $_SESSION['old']);

// L'hôtel présélectionné fixe la destination par défaut
$destinationDefaut = $old['destination'] ?? ($hotelChoisi['ville'] ?? '');

function old(array $old, string $key): string
{
    return htmlspecialchars($old[$key] ?? '', ENT_QUOTES, 'UTF-8');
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
  <title>Réserver — TunisieBooking</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
  <div class="container">
    <a class="navbar-brand" href="index.php">🇹🇳 TunisieBooking</a>
    <div class="navbar-nav">
      <a class="nav-link" href="index.php">Hôtels</a>
      <a class="nav-link active" href="reserver.php">Réserver</a>
    </div>
  </div>
</nav>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-lg-7">

      <?php if ($hotelChoisi): ?>
        <div class="alert alert-primary d-flex align-items-center gap-3">
          <span class="fs-2"><?= $hotelChoisi['emoji'] ?></span>
          <div>
            <strong><?= e($hotelChoisi['nom']) ?></strong> — <?= e($hotelChoisi['ville']) ?>,
            <?= number_format((float)$hotelChoisi['prix_nuit'], 0, ',', ' ') ?> DT / nuit
          </div>
        </div>
      <?php endif; ?>

      <div class="card shadow-sm">
        <div class="card-body p-4">
          <h1 class="h3 mb-1">Réserver votre séjour</h1>
          <p class="text-muted mb-4">Remplissez le formulaire, confirmation immédiate.</p>

          <?php if ($erreurs): ?>
            <div class="alert alert-danger">
              <strong>Merci de corriger :</strong>
              <ul class="mb-0">
                <?php foreach ($erreurs as $err): ?>
                  <li><?= e($err) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <form action="reservation.php" method="post" novalidate>

            <?php if ($hotelChoisi): ?>
              <input type="hidden" name="hotel_id" value="<?= (int)$hotelChoisi['id'] ?>">
            <?php endif; ?>

            <div class="row g-3">
              <div class="col-md-6">
                <label for="nom" class="form-label">Nom complet *</label>
                <input type="text" class="form-control" id="nom" name="nom"
                       value="<?= old($old, 'nom') ?>" required maxlength="100">
              </div>
              <div class="col-md-6">
                <label for="email" class="form-label">Email *</label>
                <input type="email" class="form-control" id="email" name="email"
                       value="<?= old($old, 'email') ?>" required maxlength="150">
              </div>
              <div class="col-md-6">
                <label for="telephone" class="form-label">Téléphone *</label>
                <input type="tel" class="form-control" id="telephone" name="telephone"
                       value="<?= old($old, 'telephone') ?>" required maxlength="30">
              </div>
              <div class="col-md-6">
                <label for="destination" class="form-label">Destination *</label>
                <select class="form-select" id="destination" name="destination" required>
                  <option value="">— Choisir —</option>
                  <?php foreach ($destinations as $d): ?>
                    <option value="<?= $d ?>" <?= $destinationDefaut === $d ? 'selected' : '' ?>>
                      <?= $d ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label for="date_arrivee" class="form-label">Date d'arrivée *</label>
                <input type="date" class="form-control" id="date_arrivee" name="date_arrivee"
                       value="<?= old($old, 'date_arrivee') ?>" required>
              </div>
              <div class="col-md-6">
                <label for="date_depart" class="form-label">Date de départ *</label>
                <input type="date" class="form-control" id="date_depart" name="date_depart"
                       value="<?= old($old, 'date_depart') ?>" required>
              </div>
              <div class="col-md-6">
                <label for="nb_personnes" class="form-label">Nombre de personnes *</label>
                <input type="number" class="form-control" id="nb_personnes" name="nb_personnes"
                       value="<?= old($old, 'nb_personnes') ?: '2' ?>" min="1" max="20" required>
              </div>
              <div class="col-12">
                <label for="message" class="form-label">Message (optionnel)</label>
                <textarea class="form-control" id="message" name="message" rows="3"
                          maxlength="1000"><?= old($old, 'message') ?></textarea>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
