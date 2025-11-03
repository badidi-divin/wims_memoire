<?php
// Connexion à la base de données
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "wims";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Récupérer les années académiques disponibles pour le filtre
$annees = $pdo->query("SELECT DISTINCT annee_academique FROM etudiant ORDER BY annee_academique DESC")->fetchAll(PDO::FETCH_COLUMN);

// Si une année est sélectionnée
$selected_year = isset($_GET['annee_academique']) && $_GET['annee_academique'] != '' ? $_GET['annee_academique'] : null;

// Requête principale avec regroupement par université
if ($selected_year) {
    $stmt = $pdo->prepare("SELECT * FROM etudiant WHERE annee_academique = :annee ORDER BY universite ASC, nomcomplet ASC");
    $stmt->execute(['annee' => $selected_year]);
} else {
    $stmt = $pdo->query("SELECT * FROM etudiant ORDER BY annee_academique DESC, universite ASC, nomcomplet ASC");
}

$etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Regrouper les étudiants par université
$grouped = [];
foreach ($etudiants as $e) {
    $grouped[$e['universite']][] = $e;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Palmarès des Étudiants</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { background: #f8f9fa; font-family: Arial, sans-serif; }
    .table thead { background-color: #0d6efd; color: white; }
    .table tbody tr:hover { background-color: #e9f5ff; }
    .container { margin-top: 30px; }
    .btn-primary { margin-bottom: 15px; }
    h2 { margin-bottom: 20px; }
    .university-title { background-color: #0d6efd; color: white; padding: 5px 10px; border-radius: 5px; margin-top: 20px; }
</style>
</head>
<body>
<div class="container">
    <h2 class="text-center text-primary">📋 Palmarès des Étudiants</h2>

    <form method="GET" class="row g-3 mb-3">
        <div class="col-md-4">
            <select name="annee_academique" class="form-select">
                <option value="">-- Toutes les années académiques --</option>
                <?php foreach ($annees as $annee): ?>
                    <option value="<?= htmlspecialchars($annee) ?>" <?= $annee == $selected_year ? 'selected' : '' ?>>
                        <?= htmlspecialchars($annee) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Filtrer</button>
        </div>
        <div class="col-md-2">
            <a href="palmares.php" class="btn btn-outline-secondary w-100">Réinitialiser</a>
        </div>
    </form>

    <?php if (count($grouped) > 0): ?>
        <?php foreach ($grouped as $univ => $students): ?>
            <div class="university-title"><?= htmlspecialchars($univ) ?></div>
            <div class="table-responsive mb-4">
                <table class="table table-bordered shadow-sm">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Nom complet</th>
                            <th>Sexe</th>
                            <th>Option</th>
                            <th>Promotion</th>
                            <th>Année Académique</th>
                            <th>Photo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $e): ?>
                        <tr>
                            <td><?= htmlspecialchars($e['code']) ?></td>
                            <td><?= htmlspecialchars($e['nomcomplet']) ?></td>
                            <td><?= htmlspecialchars($e['sexe']) ?></td>
                            <td><?= htmlspecialchars($e['option']) ?></td>
                            <td><?= htmlspecialchars($e['promotion']) ?></td>
                            <td><?= htmlspecialchars($e['annee_academique']) ?></td>
                            <td>
                                <?php if($e['photo']): ?>
                                    <img src="../uploads/photos/<?= htmlspecialchars($e['photo']) ?>" alt="photo" width="50">
                                <?php else: ?>
                                    <span class="text-muted">N/A</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="alert alert-warning text-center">⚠️ Aucun étudiant trouvé pour cette sélection.</div>
    <?php endif; ?>
</div>
</body>
</html>
