<?php
session_start();
include '../models/connexion.php';

if (!isset($_SESSION['nomcomplet'])) {
    die("Accès non autorisé.");
}

$etudiant = $_SESSION['nomcomplet'];

// Récupérer tous les paiements de l'étudiant (ordre date décroissant)
$req = $pdo->prepare("SELECT * FROM paiement WHERE etudiant = ? ORDER BY date_enreg DESC");
$req->execute([$etudiant]);
$bordereaux = $req->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Bordereaux de paiement</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      padding-bottom: 70px; /* espace menu bas */
    }
    .bottom-nav {
      position: fixed;
      bottom: 0;
      width: 100%;
      background-color: #fff;
      border-top: 1px solid #ddd;
      display: flex;
      justify-content: space-around;
      padding: 8px 0;
      z-index: 999;
    }
    .bottom-nav a {
      text-align: center;
      color: #333;
      font-size: 14px;
      text-decoration: none;
    }
    .bottom-nav a.active {
      color: #0d6efd;
      font-weight: bold;
    }

    /* Tableau scroll horizontal sur petit écran */
    .table-responsive {
      overflow-x: auto;
    }

    /* État en rouge vif ou vert */
    .etat-valide {
      color: #198754; /* bootstrap success */
      font-weight: bold;
    }
    .etat-non-valide {
      color: #dc3545; /* bootstrap danger */
      font-weight: bold;
    }

    /* Boutons regénérer/supprimer */
    .btn-sm {
      padding: 0.25rem 0.5rem;
      font-size: 0.75rem;
    }

    /* Recherche */
    #searchInput {
      max-width: 400px;
      margin-bottom: 1rem;
    }
  </style>
</head>
<body>

<div class="container mt-4">
  <h5 class="mb-3">📄 Bordereaux de Paiement</h5>

  <div class="d-flex justify-content-between align-items-center mb-3">
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalFrais">
      Générer Bordereau
    </button>
    <input type="text" id="searchInput" class="form-control" placeholder="Rechercher par code, frais, état ou date...">
  </div>

  <div class="table-responsive">
    <table class="table table-bordered align-middle">
      <thead class="table-light">
        <tr>
          <th>Code Paiement</th>
          <th>Type de Frais</th>
          <th>Montant (FC)</th>
          <th>Date Paiement</th>
          <th>État</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody id="bordereauxTableBody">
  <?php foreach ($bordereaux as $info): 
    $etat = (int)$info['etat'];
    $etatTexte = $etat === 1 ? 'Validé' : 'Non validé';
    $etatClasse = $etat === 1 ? 'text-success fw-bold' : 'text-danger fw-bold';
  ?>
    <tr>
      <td><?= htmlspecialchars($info['id_paiement']) ?></td>
      <td><?= htmlspecialchars_decode($info['type_frais']) ?></td>
      <td><?= number_format($info['frais'], 2, ',', ' ') ?> $</td>
      <td><?= htmlspecialchars($info['date_enreg']) ?></td>
      <td class="<?= $etatClasse ?>"><?= $etatTexte ?></td>
      <td>
        <a href="voir_bordereau.php?id=<?= urlencode($info['id_paiement']) ?>" class="btn btn-sm btn-outline-success me-1" title="Voir bordereau">
          <i class="fas fa-file-alt"></i>
        </a>
        <a href="../controllers/supprimer_bordereau.php?id=<?= urlencode($info['id_paiement']) ?>" 
           class="btn btn-sm btn-outline-danger" 
           title="Supprimer" 
           onclick="return confirm('Confirmez-vous la suppression de ce bordereau ?');">
          <i class="fas fa-trash-alt"></i>
        </a>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (count($bordereaux) === 0): ?>
    <tr><td colspan="6" class="text-center">Aucun bordereau trouvé.</td></tr>
  <?php endif; ?>
</tbody>

    </table>
  </div>
</div>

<!-- Menu bas mobile -->
<?php include 'menu-mobile.php'; ?>

<script src="https://kit.fontawesome.com/a2e0e6ad96.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Filtrage en temps réel
document.getElementById('searchInput').addEventListener('input', function() {
  const filter = this.value.toLowerCase();
  const rows = document.querySelectorAll('#bordereauxTableBody tr');

  rows.forEach(row => {
    const cellsText = row.textContent.toLowerCase();
    row.style.display = cellsText.includes(filter) ? '' : 'none';
  });
});
</script>

<!-- Modal de sélection de frais -->
<div class="modal fade" id="modalFrais" tabindex="-1" aria-labelledby="modalFraisLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalFraisLabel">Sélection du Frais</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      <div class="modal-body">
        <form id="formFrais">
          <div class="mb-3">
            <label for="fraisSelect" class="form-label">Choisissez un frais</label>
            <select id="fraisSelect" class="form-select" required>
              <option value="" disabled selected>-- Sélectionner --</option>
              <?php
                $promo = $_SESSION['promotion'];
                $promotion = $pdo->prepare("SELECT * FROM promotion WHERE designation = ?");
                $promotion->execute([$promo]);
                $valpromo = $promotion->fetch();
                $idpromo = $valpromo['id'] ?? 0;

                $requete = $pdo->prepare("SELECT * FROM frais WHERE promotion_id = ?");
                $requete->execute([$idpromo]);
                while ($frais = $requete->fetch()):
              ?>
                <option value="<?= $frais['id'] ?>" data-montant="<?= $frais['montant'] ?>">
                  <?= htmlspecialchars_decode($frais['libelle']) ?>
                </option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Montant (FC)</label>
            <input type="text" id="montantFrais" class="form-control" readonly>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <a id="btnGenerer" href="#" class="btn btn-primary disabled">Générer Bordereau</a>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
      </div>
    </div>
  </div>
</div>

<script>
  const fraisSelect = document.getElementById('fraisSelect');
  const montantFrais = document.getElementById('montantFrais');
  const btnGenerer = document.getElementById('btnGenerer');

  fraisSelect.addEventListener('change', function () {
    const selected = this.options[this.selectedIndex];
    const montant = selected.getAttribute('data-montant');
    const id = selected.value;

    montantFrais.value = new Intl.NumberFormat('fr-FR').format(montant);

    btnGenerer.href = 'generer_bordereau.php?id_frais=' + encodeURIComponent(id);
    btnGenerer.classList.remove('disabled');
  });
</script>

</body>
</html>
