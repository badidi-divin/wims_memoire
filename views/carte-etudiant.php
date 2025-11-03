<?php
session_start();
include('../models/connexion.php'); // Connexion PDO

if (!isset($_SESSION['universite'])) {
    $_SESSION['universite'] = "Université de Kinshasa";
}
$universite = $_SESSION['universite'];

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $pdo->prepare("SELECT * FROM etudiant WHERE id = :id AND universite = :universite");
    $stmt->execute(['id' => $id, 'universite' => $universite]);

    if ($stmt->rowCount() > 0) {
        $etudiant = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        die("Étudiant introuvable ou n'appartient pas à cette université.");
    }
} else {
    die("Paramètre 'id' manquant.");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Carte d'Étudiant - Impression</title>
<style>
    @page {
        size: 85.6mm 54mm;
        margin: 0;
    }
    body {
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
        width: 85.6mm;
        height: 54mm;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #fff; /* fond blanc */
        box-sizing: border-box;
    }
    .card {
        width: 100%;
        height: 100%;
        background-color: #fff;
        border: 2px solid #1E90FF; /* contour bleu */
        border-radius: 8px;
        position: relative;
        padding: 5px;
        display: flex;
        flex-direction: row;
        align-items: center;
        box-shadow: 0 0 5px rgba(0,0,0,0.2);
    }
    /* Barre décorative en haut rouge */
    .card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 8px;
        background-color: #FF4500; /* rouge */
        border-top-left-radius: 8px;
        border-top-right-radius: 8px;
    }
    .photo {
        flex: 1;
        text-align: center;
    }
    .photo img {
        width: 90px;
        height: 110px;
        border-radius: 5px;
        border: 2px solid #1E90FF; /* bord bleu */
        object-fit: cover;
    }
    .details {
        flex: 2;
        padding-left: 8px;
        font-size: 10pt;
    }
    .details h2 {
        font-size: 12pt;
        margin: 0 0 5px 0;
        text-transform: uppercase;
        color: #1E90FF; /* titre bleu */
    }
    .details .info {
        margin-bottom: 3px;
    }
    .details .label {
        font-weight: bold;
        color: #FF4500; /* labels rouge */
    }
    @media print {
        body {
            width: 85.6mm;
            height: 54mm;
        }
    }
</style>
</head>
<body onload="window.print();">
    <div class="card">
        <div class="photo">
            <img src="../uploads/photos/<?= htmlspecialchars($etudiant['photo']) ?>" alt="Photo Étudiant">
        </div>
        <div class="details">
            <h2>Carte d'Étudiant</h2>
            <div class="info"><span class="label">Université :</span> <?= htmlspecialchars($universite) ?></div>
            <div class="info"><span class="label">Code :</span> <?= htmlspecialchars($etudiant['code']) ?></div>
            <div class="info"><span class="label">Nom :</span> <?= htmlspecialchars($etudiant['nomcomplet']) ?></div>
            <div class="info"><span class="label">Sexe :</span> <?= htmlspecialchars($etudiant['sexe']) ?></div>
            <div class="info"><span class="label">Option :</span> <?= htmlspecialchars($etudiant['option']) ?></div>
            <div class="info"><span class="label">Promotion :</span> <?= htmlspecialchars($etudiant['promotion']) ?></div>
            <div class="info"><span class="label">Année Académique :</span> <?= htmlspecialchars($etudiant['annee_academique']) ?></div>
        </div>
    </div>
</body>
</html>
