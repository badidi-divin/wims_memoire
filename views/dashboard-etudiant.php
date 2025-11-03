<?php
session_start();
include '../models/connexion.php';

$etudiant = $_SESSION['nomcomplet'];
$id_etudiant = $_SESSION['code']; // Assure-toi que tu as stocké cela dans la session

// 1. Total à payer (somme de `a_payer` dans paiement)
$sqlTotalFrais = $pdo->prepare("SELECT SUM(a_payer) as total FROM paiement WHERE etudiant = ? ");
$sqlTotalFrais->execute([$etudiant]);
$totalFrais = $sqlTotalFrais->fetch()['total'] ?? 0;

// 2. Total payé (somme de `frais` validés uniquement)
$sqlTotalPaye = $pdo->prepare("SELECT SUM(frais) as total FROM paiement WHERE etudiant = ? AND etat = 1");
$sqlTotalPaye->execute([$etudiant]);
$totalPaye = $sqlTotalPaye->fetch()['total'] ?? 0;

// 3. Reste à payer
$montantReste = max($totalFrais - $totalPaye, 0);

// 4. Promotion
$promo = $_SESSION['promotion'];
$promotion = $pdo->prepare("SELECT * FROM promotion WHERE designation = ?");
$promotion->execute([$promo]);
$valpromo = $promotion->fetch();
$idpromo = $valpromo['id'] ?? 0;

$requete = $pdo->prepare("SELECT * FROM frais WHERE promotion_id = ?");
$requete->execute([$idpromo]);

// Récupérer la promotion
$promo = $_SESSION['promotion'] ?? '';
$promotion = $pdo->prepare("SELECT * FROM promotion WHERE designation = ?");
$promotion->execute([$promo]);
$valpromo = $promotion->fetch();
$idpromo = $valpromo['id'] ?? 0;

// Récupérer les frais liés à la promotion
$requete = $pdo->prepare("SELECT * FROM frais WHERE promotion_id = ?");
$requete->execute([$idpromo]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Étudiant</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap + FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
        body {
            background-color: #f5f6fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        .dashboard-card {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .table thead th {
            background-color: #343a40;
            color: white;
        }
        .logo {
            max-width: 140px;
        }
        .table-responsive {
            overflow-x: auto;
        }
        .container {
            max-width: 100%;
            padding-left: 10px;
            padding-right: 10px;
        }
        @media (max-width: 576px) {
            .fs-4 {
                font-size: 1.2rem !important;
            }
            h5 {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>

<div class="container py-3">
    <!-- Logo & Bienvenue -->
    <div class="text-center mb-3">
        <img src="../ressources/img/ispt.jpeg" alt="Logo Institution" class="logo" width="50" height="70">
        <h5 class="mt-2">
            <?= htmlspecialchars($_SESSION['nomcomplet']) ?> - 
            <?= htmlspecialchars($_SESSION['option']) ?> - 
            <?= htmlspecialchars($_SESSION['promotion']) ?>
        </h5>
        <p>Année en cours : <?= date('Y') ?></p>
    </div>

    <!-- Résumé Paiement -->
    <div class="row g-3 mb-3">
        <div class="col-md-6 col-sm-12">
            <div class="p-3 bg-success text-white dashboard-card">
                <h5><i class="fas fa-wallet"></i> Total Payé</h5>
                <p class="fs-4"><?= number_format($totalPaye, 0, ',', ' ') ?> $</p>
                <span class="badge <?= $montantReste == 0 ? 'bg-light text-success' : 'bg-light text-danger' ?>">
                    <?= $montantReste == 0 ? 'Validé' : 'Non validé' ?>
                </span>
            </div>
        </div>
        <div class="col-md-6 col-sm-12">
            <div class="p-3 bg-warning text-dark dashboard-card">
                <h5><i class="fas fa-money-check-alt"></i> Montant Restant</h5>
                <p class="fs-4"><?= number_format($montantReste, 0, ',', ' ') ?> $</p>
            </div>
        </div>
    </div>

    <!-- Tableau des Frais -->
    <div class="card dashboard-card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-list"></i> Liste des Frais à Payer</h5>
        </div>
        <div class="card-body p-0 table-responsive">
        <div class="container py-3">
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Frais</th>
                    <th>Montant (FC)</th>
                    <th>Date Limite</th>
                    <th>État</th>
                    <th>Échéance</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($fraisinfo = $requete->fetch()): 
                // libelle brut et décodé (pour gérer encodage HTML entities)
                $libelle_brut = $fraisinfo['libelle'];
                $libelle_decode = htmlspecialchars_decode($libelle_brut);

                $dateLimite = $fraisinfo['date_limite'];
                $montantFrais = $fraisinfo['montant'];

                // Chercher paiement avec libelle décodé
                $stmtPaiement = $pdo->prepare("SELECT * FROM paiement WHERE etudiant = ? AND type_frais = ?");
                $stmtPaiement->execute([$etudiant, $libelle_decode]);
                $paiement = $stmtPaiement->fetch();

                // Si pas trouvé, essayer avec libelle brut
                if (!$paiement) {
                    $stmtPaiement->execute([$etudiant, $libelle_brut]);
                    $paiement = $stmtPaiement->fetch();
                }

                $etat = $paiement['etat'] ?? null;
                $reste = $paiement['reste'] ?? 0;
                $a_payer = $paiement['a_payer'] ?? 0;

                // Logique spéciale pour "Frais academique"
                if (strtolower($libelle_decode) === 'frais academique' || strtolower($libelle_brut) === 'frais academique') {
                    if ($etat == 1) {
                        $etatBadge = '<span class="badge bg-success">Payé</span>';
                    } elseif ($paiement && $reste > 0 && $a_payer > 0) {
                        $etatBadge = '<span class="badge bg-warning text-dark">En cours</span>';
                    } else {
                        $etatBadge = '<span class="badge bg-danger">Non payé</span>';
                    }
                } else {
                    // Pour les autres frais : payé ou non payé seulement
                    if ($etat == 1) {
                        $etatBadge = '<span class="badge bg-success">Payé</span>';
                    } else {
                        $etatBadge = '<span class="badge bg-danger">Non payé</span>';
                    }
                }

                // Calcul échéance
                $diff = date_diff(date_create(date('Y-m-d')), date_create($dateLimite));
                $jours = (int)$diff->format('%R%a');
                $echeance = $jours >= 0 
                    ? "Dans $jours jour" . ($jours > 1 ? 's' : '') 
                    : "<span class='text-danger'>Retard de " . abs($jours) . " jour" . (abs($jours) > 1 ? 's' : '') . "</span>";
            ?>
            <tr>
                <td><?= htmlspecialchars($libelle_decode, ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= number_format($montantFrais, 0, ',', ' ') ?> FC</td>
                <td><?= htmlspecialchars($dateLimite) ?></td>
                <td><?= $etatBadge ?></td>
                <td><?= $echeance ?></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>

        </div>
    </div>

    <!-- Menu mobile -->
    <?php include 'menu-mobile.php'; ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
