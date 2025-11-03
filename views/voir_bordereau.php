<?php
require_once '../models/connexion.php';

if (!isset($_GET['id'])) {
    die("ID non fourni.");
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM paiement WHERE id_paiement = ?");
$stmt->execute([$id]);
$info = $stmt->fetch();

if (!$info) {
    die("Aucun bordereau trouvé.");
}

$etat = (int)$info['etat'];
$etatTexte = $etat === 1 ? 'Validé' : 'Non validé';
$etatClasse = $etat === 1 ? 'text-success fw-bold' : 'text-danger fw-bold';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Voir Bordereau</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow">
    <div class="card-header bg-primary text-white">
      <h4 class="mb-0">Détails du bordereau</h4>
    </div>
    <div class="card-body">
      <p><strong>ID Paiement :</strong> <?= htmlspecialchars($info['id_paiement']) ?></p>
      <p><strong>Type de frais :</strong> <?= htmlspecialchars_decode($info['type_frais']) ?></p>
      <p><strong>Montant :</strong> <?= number_format($info['frais'], 2, ',', ' ') ?> $</p>
      <p><strong>Date d'enregistrement :</strong> <?= htmlspecialchars($info['date_enreg']) ?></p>
      <p><strong>État :</strong> <span class="<?= $etatClasse ?>"><?= $etatTexte ?></span></p>
      <a href="bordereaux.php" class="btn btn-secondary mt-3">Retour</a>
    </div>
  </div>
</div>

</body>
</html>
