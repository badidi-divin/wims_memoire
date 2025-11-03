<?php
session_start();
require_once '../models/connexion.php'; // $pdo doit être l'objet PDO

$universite = $_SESSION['universite'] ?? null;
if (!$universite) {
    die("Université non définie.");
}

// Récupérer les valeurs distinctes pour les listes déroulantes (filtrage)
function getDistinctValues(PDO $pdo, string $column, string $universite) {
    $stmt = $pdo->prepare("SELECT DISTINCT `$column` FROM etudiant WHERE universite = ? AND `$column` <> '' AND `$column` IS NOT NULL ORDER BY `$column` ASC");
    $stmt->execute([$universite]);
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

$codes = getDistinctValues($pdo, 'code', $universite);
$promotions = getDistinctValues($pdo, 'promotion', $universite);
$options = getDistinctValues($pdo, 'option', $universite);
$annees = getDistinctValues($pdo, 'annee_academique', $universite);

// Construction de la requête avec filtres
$sql = "SELECT * FROM etudiant WHERE universite = ?";
$params = [$universite];

if (!empty($_GET['code'])) {
    $sql .= " AND code = ?";
    $params[] = $_GET['code'];
}
if (!empty($_GET['promotion'])) {
    $sql .= " AND promotion = ?";
    $params[] = $_GET['promotion'];
}
if (!empty($_GET['option'])) {
    $sql .= " AND `option` = ?";
    $params[] = $_GET['option'];
}
if (!empty($_GET['annee'])) {
    $sql .= " AND annee_academique = ?";
    $params[] = $_GET['annee'];
}

$sql .= " ORDER BY nomcomplet ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$listeEtudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Liste des étudiants</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
    @media print {
        .print-hide {
            display: none !important;
        }
    }
    </style>
</head>
<body class="p-4">

<div class="print-hide">
    <h3 class="text-center mb-4">Filtrer les étudiants par critères</h3>

    <form method="GET" action="">
        <div class="form-row">
            <div class="form-group col-md-3">
                <select name="code" class="form-control">
                    <option value="">-- Code --</option>
                    <?php foreach ($codes as $c): ?>
                        <option value="<?= htmlspecialchars($c) ?>" <?= (($_GET['code'] ?? '') === $c) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group col-md-3">
                <select name="promotion" class="form-control">
                    <option value="">-- Promotion --</option>
                    <?php foreach ($promotions as $p): ?>
                        <option value="<?= htmlspecialchars($p) ?>" <?= (($_GET['promotion'] ?? '') === $p) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group col-md-3">
                <select name="option" class="form-control">
                    <option value="">-- Option --</option>
                    <?php foreach ($options as $o): ?>
                        <option value="<?= htmlspecialchars($o) ?>" <?= (($_GET['option'] ?? '') === $o) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($o) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group col-md-3">
                <select name="annee" class="form-control">
                    <option value="">-- Année académique --</option>
                    <?php foreach ($annees as $a): ?>
                        <option value="<?= htmlspecialchars($a) ?>" <?= (($_GET['annee'] ?? '') === $a) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($a) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="text-center mt-3 mb-3">
            <button type="submit" class="btn btn-primary">Filtrer</button>
            <a href="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" class="btn btn-secondary ml-2">Réinitialiser</a>
        </div>

        <div class="text-center mb-3">
            <button type="button" class="btn btn-primary" onclick="imprimerListe()">
                <i class="fas fa-print"></i> Imprimer la liste
            </button>
        </div>
    </form>
</div>

<hr />

<h4 class="text-center mb-4">Liste des étudiants</h4>

<table class="table table-bordered table-striped table-hover">
    <thead class="thead-dark">
        <tr>
            <th>ID</th>
            <th>Code</th>
            <th>Nom complet</th>
            <th>Sexe</th>
            <th>Option</th>
            <th>Promotion</th>
            <th>Année académique</th>
            <th>Université</th>
            <th>Téléphone</th>
            <th>Date</th>
            
        </tr>
    </thead>
    <tbody>
        <?php if (count($listeEtudiants) > 0): ?>
            <?php foreach ($listeEtudiants as $etudiant): ?>
                <tr>
                    <td><?= htmlspecialchars($etudiant['id']) ?></td>
                    <td><?= htmlspecialchars($etudiant['code']) ?></td>
                    <td><?= htmlspecialchars($etudiant['nomcomplet']) ?></td>
                    <td><?= htmlspecialchars($etudiant['sexe']) ?></td>
                    <td><?= htmlspecialchars($etudiant['option']) ?></td>
                    <td><?= htmlspecialchars($etudiant['promotion']) ?></td>
                    <td><?= htmlspecialchars($etudiant['annee_academique']) ?></td>
                    <td><?= htmlspecialchars($etudiant['universite']) ?></td>
                    <td><?= htmlspecialchars($etudiant['telephone']) ?></td>
                    <td><?= htmlspecialchars($etudiant['dates']) ?></td>
                   
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="11" class="text-center">Aucun étudiant trouvé pour ces critères.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<script>
function imprimerListe() {
    window.print();
}
</script>

<!-- FontAwesome for print icon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

</body>
</html>
