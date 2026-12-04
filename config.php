<?php
// Connexion PDO à MySQL — adaptez les identifiants à votre environnement (XAMPP, WAMP…)
declare(strict_types=1);

const DB_HOST = '127.0.0.1';
const DB_NAME = 'tunisie_booking';
const DB_USER = 'root';
const DB_PASS = '';

function getPdo(): PDO
{
    if (getenv('APP_ENV') === 'production') {
        foreach (['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS'] as $variable) {
            if (getenv($variable) === false) {
                throw new PDOException('Missing required database environment variable: ' . $variable);
            }
        }
    }

    $host = getenv('DB_HOST') ?: DB_HOST;
    $name = getenv('DB_NAME') ?: DB_NAME;
    $user = getenv('DB_USER') ?: DB_USER;
    $password = getenv('DB_PASS');
    $port = getenv('DB_PORT');

    $dsn = 'mysql:host=' . $host . ';dbname=' . $name . ';charset=utf8mb4';
    if ($port !== false && $port !== '') {
        $dsn .= ';port=' . $port;
    }

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    return new PDO($dsn, $user, $password === false ? DB_PASS : $password, $options);
}
