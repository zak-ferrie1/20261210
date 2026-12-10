<?php

declare(strict_types=1);

require_once __DIR__ . "/lib/database.php";

try {
    $pdo = obtenirConnexion();
    echo "Connexion réussie";
} catch (PDOException $exception) {
    echo "Connexion impossible";
}