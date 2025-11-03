<?php
    require_once('../models/connexion.php');
    session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idUser = $_POST['idUser'] ?? null;
    $latitude = $_POST['latitude'] ?? null;
    $longitude = $_POST['longitude'] ?? null;

    if (!$idUser || !$latitude || !$longitude) {
        echo "Coordonnées manquantes";
        exit;
    }
    $region = "$latitude,$longitude";

    // ⚠️ Remplace par ta vraie clé API
    $googleApiKey = "TA_CLE_API_GOOGLE"; 
    $url = "https://maps.googleapis.com/maps/api/geocode/json?latlng=$latitude,$longitude&key=$googleApiKey";

    $response = file_get_contents($url);
    $data = json_decode($response, true);

    $details = "Adresse inconnue";
    if ($data && $data['status'] === 'OK') {
        $details = $data['results'][0]['formatted_address'];
    }

    $requete = "INSERT INTO presence_etudiant (code_etudiant, cle, etat, region, details) VALUES (?, ?, ?, ?, ?)";
    $params = [$_SESSION['code'], $idUser, 1, $region, $details];

    $stmt = $pdo->prepare($requete);
    $stmt->execute($params);

    echo "success";
}

