<?php
// autocomplete_universite.php
header('Content-Type: application/json; charset=utf-8');
if (!isset($_GET['term']) || strlen($_GET['term']) < 2) {
    echo json_encode([]);
    exit;
}

$term = $_GET['term'];

$host = 'localhost';
$dbname = 'wims';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare("SELECT DISTINCT universite FROM etudiant WHERE universite LIKE :term LIMIT 10");
    $stmt->execute([':term' => "%$term%"]);
    $results = $stmt->fetchAll(PDO::FETCH_COLUMN);

    echo json_encode($results);

} catch (PDOException $e) {
    echo json_encode([]);
}
