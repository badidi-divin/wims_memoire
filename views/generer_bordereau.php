<?php
session_start();
require_once '../models/connexion.php';

if (!isset($_SESSION['nomcomplet']) || !isset($_GET['id_frais'])) {
    die("Accès non autorisé.");
}

$etudiant = $_SESSION['nomcomplet'];
$id_frais = $_GET['id_frais'];

// Récupérer infos frais
$stmt = $pdo->prepare("SELECT libelle, montant FROM frais WHERE id = ?");
$stmt->execute([$id_frais]);
$frais_info = $stmt->fetch();

if (!$frais_info) {
    die("Frais introuvable.");
}

$type_frais = $frais_info['libelle'];
$montant_total = (float) $frais_info['montant'];

// Récupérer montant déjà payé
$stmt2 = $pdo->prepare("SELECT SUM(frais) AS total_paye FROM paiement WHERE etudiant = ? AND type_frais = ?");
$stmt2->execute([$etudiant, $type_frais]);
$row = $stmt2->fetch();
$total_paye = (float) ($row['total_paye'] ?? 0);

$reste = $montant_total - $total_paye;

$errors = [];
$success = false;

// Cas où le frais est déjà payé intégralement
$deja_paye = false;
if ($reste <= 0) {
    $deja_paye = true;
}

// Si formulaire soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$deja_paye) {
    $montant_paye_maintenant = isset($_POST['montant_paye']) ? (float) $_POST['montant_paye'] : 0;

    if ($montant_paye_maintenant <= 0) {
        $errors[] = "Veuillez entrer un montant valide.";
    } elseif ($montant_paye_maintenant > $reste) {
        $errors[] = "Le montant à payer ne peut pas dépasser le reste dû (" . number_format($reste, 2, ',', ' ') . " FC).";
    }

    if (empty($errors)) {
        $nouveau_reste = $reste - $montant_paye_maintenant;

        // Générer un code unique id_paiement
        function genererCodePaiement($length = 5) {
            return substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, $length);
        }
        $id_paiement = genererCodePaiement();

        // Insertion paiement
        $stmt3 = $pdo->prepare("INSERT INTO paiement 
            (id_paiement, etudiant, type_frais, frais, a_payer, reste, etat, date_enreg, date_paiement) 
            VALUES (?, ?, ?, ?, ?, ?, 0, NOW(), '')");

        $success = $stmt3->execute([
            $id_paiement,
            $etudiant,
            $type_frais,
            $montant_paye_maintenant,
            $montant_total,
            $nouveau_reste
        ]);

        if ($success) {
            echo "<script>alert('Bordereau généré avec succès. Code paiement: $id_paiement'); window.location.href='bordereaux.php';</script>";
            exit;
        } else {
            $errors[] = "Erreur lors de l'enregistrement du paiement.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Générer Bordereau - Paiement</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            padding-bottom: 70px; /* Pour que le contenu ne soit pas caché par le menu mobile */
            background-color: #f8f9fa;
        }
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 60px;
            background: #343a40;
            display: flex;
            justify-content: space-around;
            align-items: center;
            z-index: 1050;
        }
        .bottom-nav a {
            color: #adb5bd;
            font-size: 24px;
            text-align: center;
            flex-grow: 1;
            text-decoration: none;
            transition: color 0.3s;
        }
        .bottom-nav a.active,
        .bottom-nav a:hover {
            color: #ffc107;
        }
        .container {
            max-width: 480px;
        }
    </style>
</head>
<body>
<div class="container py-4">

    <h3 class="mb-4">Paiement du frais : <strong><?= htmlspecialchars_decode($type_frais) ?></strong></h3>

    <?php if ($deja_paye): ?>
        <div class="alert alert-success">
            <h5><i class="fas fa-check-circle"></i> Frais déjà réglé</h5>
            <p>Vous avez déjà payé la totalité de ce frais.</p>
        </div>
    <?php else: ?>

        <p>Montant total dû : <strong><?= number_format($montant_total, 2, ',', ' ') ?> FC</strong></p>
        <p>Montant déjà payé : <strong><?= number_format($total_paye, 2, ',', ' ') ?> FC</strong></p>
        <p>Reste à payer : <strong><?= number_format($reste, 2, ',', ' ') ?> FC</strong></p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label for="montant_paye" class="form-label">Montant à payer (max <?= number_format($reste, 2, ',', ' ') ?> FC) :</label>
                <input type="number" step="0.01" min="0.01" max="<?= $reste ?>" name="montant_paye" id="montant_paye" class="form-control" required
                value="<?= isset($_POST['montant_paye']) ? htmlspecialchars($_POST['montant_paye']) : '' ?>">
            </div>
            <button type="submit" class="btn btn-primary w-100">Générer le bordereau</button>
        </form>

    <?php endif; ?>
</div>

<?php
    include 'menu-mobile.php';
?>

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
