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
    // Term trop court
    echo json_encode([]);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT DISTINCT annee_academique FROM etudiant WHERE annee_academique LIKE :term ORDER BY annee_academique LIMIT 10");
    $stmt->execute([':term' => "%$term%"]);
    $annees = $stmt->fetchAll(PDO::FETCH_COLUMN);

    echo json_encode($annees);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([]);
}
