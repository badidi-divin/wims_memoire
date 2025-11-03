<?php
require_once('../models/connexion.php'); // fichier où $pdo est initialisé

if (isset($_GET['action'], $_GET['id'])) {
    $action = $_GET['action'];
    $idPaiement = $_GET['id']; // garder la chaîne telle quelle, pas de (int)

    // Déterminer la nouvelle valeur de 'etat' selon l'action
    if ($action === 'valider') {
        $nouvelEtat = 1;
    } elseif ($action === 'rejeter') {
        $nouvelEtat = 0;
    } else {
        die('Action invalide.');
    }

    try {
        $stmt = $pdo->prepare("UPDATE paiement SET etat = :etat WHERE id_paiement = :id");
        $stmt->bindParam(':etat', $nouvelEtat, PDO::PARAM_INT);
        $stmt->bindParam(':id', $idPaiement, PDO::PARAM_STR); // important : string ici
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            header("Location: bondepaiement.php?message=success");
            exit();
        } else {
            header("Location: bondepaiement.php?message=nochange&id=" . urlencode($idPaiement));
            exit();
        }
    } catch (PDOException $e) {
        die("Erreur lors de la mise à jour : " . $e->getMessage());
    }
} else {
    die('Paramètres manquants.');
}
