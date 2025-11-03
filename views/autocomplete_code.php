<?php
// Connexion à la base de données
$host = 'localhost';
$dbname = 'wims';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([]);
    exit;
}

$term = $_GET['term'] ?? '';
$term = trim($term);

if (strlen($term) < 2) {
    // Term trop court : on renvoie vide pour éviter trop de charge
    echo json_encode([]);
    exit;
}

try {
    // Recherche distincte pour éviter doublons
    $stmt = $pdo->prepare("SELECT DISTINCT code FROM etudiant WHERE code LIKE :term ORDER BY code LIMIT 10");
    $stmt->execute([':term' => "%$term%"]);
    $codes = $stmt->fetchAll(PDO::FETCH_COLUMN);

    echo json_encode($codes);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([]);
}
