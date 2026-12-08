<?php
// Traitement du formulaire : validation, insertion PDO, puis page de confirmation (PRG)
declare(strict_types=1);

session_start();
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: reserver.php');
    exit;
}

$destinations = ['Tunis', 'Sousse', 'Hammamet', 'Djerba', 'Monastir', 'Tozeur'];

// --- Récupération et nettoyage ---
$data = [
    'nom'          => trim($_POST['nom'] ?? ''),
    'email'        => trim($_POST['email'] ?? ''),
    'telephone'    => trim($_POST['telephone'] ?? ''),
    'destination'  => trim($_POST['destination'] ?? ''),
    'date_arrivee' => trim($_POST['date_arrivee'] ?? ''),
    'date_depart'  => trim($_POST['date_depart'] ?? ''),
    'nb_personnes' => (int)($_POST['nb_personnes'] ?? 0),
    'message'      => trim($_POST['message'] ?? ''),
];

// Hôtel éventuellement présélectionné depuis l'accueil
$hotelId = filter_input(INPUT_POST, 'hotel_id', FILTER_VALIDATE_INT) ?: null;

// --- Validation côté serveur ---
$erreurs = [];
if ($data['nom'] === '' || mb_strlen($data['nom']) > 100) {
    $erreurs[] = 'Le nom est obligatoire (100 caractères max).';
}
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $erreurs[] = 'Adresse email invalide.';
}
if ($data['telephone'] === '' || !preg_match('/^[0-9+\s().-]{6,30}$/', $data['telephone'])) {
    $erreurs[] = 'Numéro de téléphone invalide.';
}
if (!in_array($data['destination'], $destinations, true)) {
    $erreurs[] = 'Destination invalide.';
}
$d1 = DateTime::createFromFormat('Y-m-d', $data['date_arrivee']);
$d2 = DateTime::createFromFormat('Y-m-d', $data['date_depart']);
$aujourdhui = new DateTime('today');
if (!$d1 || $d1->format('Y-m-d') !== $data['date_arrivee']) {
    $erreurs[] = "Date d'arrivée invalide.";
} elseif ($d1 < $aujourdhui) {
    $erreurs[] = "La date d'arrivée ne peut pas être dans le passé.";
}
if (!$d2 || $d2->format('Y-m-d') !== $data['date_depart']) {
    $erreurs[] = 'Date de départ invalide.';
} elseif ($d1 && $d2 <= $d1) {
    $erreurs[] = 'La date de départ doit être après la date d\'arrivée.';
}
if ($data['nb_personnes'] < 1 || $data['nb_personnes'] > 20) {
    $erreurs[] = 'Nombre de personnes entre 1 et 20.';
}

// Vérifier que l'hôtel existe en base
if ($hotelId !== null) {
    try {
        $stmtHotel = getPdo()->prepare('SELECT id FROM hotels WHERE id = :id');
        $stmtHotel->execute([':id' => $hotelId]);
        if (!$stmtHotel->fetch()) {
            $erreurs[] = 'Hôtel inconnu.';
            $hotelId = null;
        }
    } catch (PDOException $e) {
        $hotelId = null;
    }
}

// --- Retour au formulaire si erreurs ---
if ($erreurs) {
    $_SESSION['erreurs'] = $erreurs;
    $_SESSION['old'] = $data;
    $cible = 'reserver.php' . ($hotelId ? '?hotel_id=' . $hotelId : '');
    header('Location: ' . $cible);
    exit;
}

// --- Insertion en base avec requête préparée ---
try {
    $pdo = getPdo();
    $stmt = $pdo->prepare(
        'INSERT INTO reservations
           (nom, email, telephone, destination, hotel_id, date_arrivee, date_depart, nb_personnes, message)
         VALUES
           (:nom, :email, :telephone, :destination, :hotel_id, :date_arrivee, :date_depart, :nb_personnes, :message)'
    );
    $stmt->execute([
        ':nom'          => $data['nom'],
        ':email'        => $data['email'],
        ':telephone'    => $data['telephone'],
        ':destination'  => $data['destination'],
        ':hotel_id'     => $hotelId,
        ':date_arrivee' => $data['date_arrivee'],
        ':date_depart'  => $data['date_depart'],
        ':nb_personnes' => $data['nb_personnes'],
        ':message'      => $data['message'] !== '' ? $data['message'] : null,
    ]);
    $id = (int)$pdo->lastInsertId();
} catch (PDOException $e) {
    http_response_code(500);
    exit('Erreur serveur : impossible d\'enregistrer la réservation.');
}

// --- PRG : redirection vers la page de confirmation ---
header('Location: confirmation.php?id=' . $id);
exit;
