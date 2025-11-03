<?php
// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "wims");
if ($conn->connect_error) {
  die("Erreur de connexion: " . $conn->connect_error);
}

// Récupérer les années académiques disponibles
$annees = [];
$res = $conn->query("SELECT DISTINCT annee_academique FROM etudiant ORDER BY annee_academique DESC");
while ($row = $res->fetch_assoc()) {
    $annees[] = $row['annee_academique'];
}

// Traitement AJAX pour retour dynamique
if (isset($_GET['live']) && isset($_GET['q'])) {
  $q = $conn->real_escape_string($_GET['q']);
  $fields = ["code", "nomcomplet", "option", "promotion", "universite"];
  $results = [];

  foreach ($fields as $field) {
    $sql = "SELECT DISTINCT `$field` FROM etudiant WHERE `$field` LIKE '%$q%'";
    $res = $conn->query($sql);
    while($row = $res->fetch_assoc()) {
      if($row[$field]) $results[] = $row[$field];
    }
  }

  echo json_encode(array_unique($results));
  exit;
}

// Traitement principal de la recherche
$resultats_recherche = null;
if (isset($_GET['filters']) || isset($_GET['annee_academique'])) {
  $keywords = isset($_GET['filters']) && !empty($_GET['filters']) ? explode(',', $_GET['filters']) : [];
  $keywords = array_map(function($word) use ($conn) {
    return $conn->real_escape_string(trim($word));
  }, $keywords);

  $where = [];
  foreach ($keywords as $key) {
    $or = [];
    foreach (["code", "nomcomplet", "option", "promotion", "universite"] as $field) {
      $or[] = "`$field` LIKE '%$key%'";
    }
    $where[] = '(' . implode(' OR ', $or) . ')';
  }

  // Filtrer par année académique si sélectionnée
  if (isset($_GET['annee_academique']) && $_GET['annee_academique'] != '') {
    $annee = $conn->real_escape_string($_GET['annee_academique']);
    $where[] = "`annee_academique` = '$annee'";
  }

  $sql = "SELECT * FROM etudiant";
  if (!empty($where)) {
    $sql .= " WHERE " . implode(' AND ', $where);
  }
  $resultats_recherche = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<title>🔍 Recherche assistée des étudiants</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
  body {
    background: #f8f9fa;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    padding-bottom: 2rem;
  }
  marquee {
    background: #0d6efd;
    color: white;
    font-weight: 700;
    font-size: 1.1rem;
    padding: 0.5rem 0;
    border-radius: 0 0 0.3rem 0.3rem;
    box-shadow: 0 2px 6px rgb(13 110 253 / 0.3);
    margin-bottom: 2rem;
  }
  h2 {
    font-weight: 700;
    color: #212529;
    margin-bottom: 2rem;
    text-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
  }
  form input.form-control, form select.form-select {
    box-shadow: inset 0 1px 3px rgb(0 0 0 / 0.1);
    transition: box-shadow 0.3s ease;
  }
  form input.form-control:focus, form select.form-select:focus {
    box-shadow: 0 0 8px #0d6efd;
    border-color: #0d6efd;
  }
  .btn-primary {
    background-color: #0d6efd;
    border-color: #0d6efd;
    font-weight: 600;
    letter-spacing: 0.05em;
    transition: background-color 0.3s ease;
  }
  .btn-primary:hover, .btn-primary:focus {
    background-color: #084ed8;
    border-color: #084ed8;
  }
  .btn-info {
    background-color: #17a2b8;
    border-color: #17a2b8;
    font-weight: 600;
    letter-spacing: 0.05em;
  }
  .btn-info:hover, .btn-info:focus {
    background-color: #117a8b;
    border-color: #117a8b;
  }
  table.table {
    background: white;
    box-shadow: 0 4px 12px rgb(0 0 0 / 0.1);
    border-radius: 0.3rem;
    overflow: hidden;
  }
  table.table thead {
    background-color: #0d6efd;
    color: white;
    font-weight: 700;
  }
  table.table tbody tr:hover {
    background-color: #e9f5ff;
    cursor: pointer;
    transition: background-color 0.25s ease;
  }
  .alert-warning {
    font-weight: 600;
    font-size: 1.1rem;
    text-align: center;
    margin-top: 2rem;
    border-radius: 0.3rem;
    box-shadow: 0 2px 8px rgb(255 193 7 / 0.3);
  }
  #live-feedback > div {
    border-radius: 0.3rem;
    margin-bottom: 0.7rem;
    font-size: 0.9rem;
  }
</style>
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

  <!-- HEADER -->
<header class="bg-white shadow-sm mb-4">
  <div class="container d-flex align-items-center py-3">
    <img src="../ressources/img/images.jpeg" alt="Logo ministère" width="70" class="me-3" />
    <div>
      <h1 class="h4 text-primary mb-1">
        MINISTÈRE DE L'ENSEIGNEMENT SUPÉRIEUR ET UNIVERSITAIRE
      </h1>
      <p class="mb-0 text-muted small" style="font-size: 11px;">
        PLATEFORME D'IDENTIFICATION NATIONALE DES ÉTUDIANTS
      </p>
      <!-- Lien visible vers le palmarès -->
      <a target="_blank" href="palmares.php" class="btn btn-sm btn-outline-primary mt-2">
        Voir le palmarès des étudiants
      </a>
    </div>
  </div>
</header>



  <!-- MARQUEE -->
  <marquee>🎓 Plateforme de recherche assistée des étudiants — Veuillez vous identifiez</marquee>

  <!-- CONTENU PRINCIPAL -->
  <main class="container flex-grow-1">

    <div class="text-end mb-2">
      <a href="choix.php" class="btn btn-sm btn-outline-primary">🔒 Connexion Administrateurs</a>
    </div>

    <h2 class="text-center text-dark fw-bold mb-4">🔍 Recherche</h2>

    <!-- FORMULAIRE -->
    <form method="GET" class="row g-3 mb-4">
      <div class="col-md-4">
        <input type="text" name="filters" id="searchInput" class="form-control form-control-lg" placeholder="Tapez nom, code, option..." list="suggestions" autocomplete="off" value="<?= isset($_GET['filters']) ? htmlspecialchars($_GET['filters']) : '' ?>"/>
        <datalist id="suggestions"></datalist>
      </div>
      <div class="col-md-3">
        <select name="annee_academique" class="form-select form-select-lg">
          <option value="">-- Toutes les années --</option>
          <?php foreach($annees as $annee_option): ?>
            <option value="<?= htmlspecialchars($annee_option) ?>" <?= (isset($_GET['annee_academique']) && $_GET['annee_academique']==$annee_option)?'selected':'' ?>>
              <?= htmlspecialchars($annee_option) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-primary btn-lg w-100">Rechercher</button>
      </div>
     <div class="col-md-2">
  <a href="accueil.php" class="btn btn-outline-secondary ">Réinitialiser</a>
</div>
<div class="col-md-1">
  <button type="button" class="btn btn-outline-secondary" onclick="window.print()">Imprimer</button>
</div>

    </form>

    <!-- LIVE FEEDBACK -->
    <div id="live-feedback" class="mb-4"></div>

    <!-- TABLEAU DE RÉSULTATS -->
    <?php if (isset($resultats_recherche)): ?>
      <?php if ($resultats_recherche->num_rows > 0): ?>
        <div class="table-responsive mb-5">
          <h4 class="mb-3">📋 Résultats de la recherche :</h4>
          <table class="table table-bordered table-hover shadow-sm bg-white align-middle">
  <thead class="table-primary text-center">
    <tr>
      <th>Code</th>
      <th>Nom complet</th>
      <th>Option</th>
      <th>Promotion</th>
      <th>Université</th>
      <th>Année Académique</th>
      <th>Photo</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php while($row = $resultats_recherche->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['code']) ?></td>
        <td><?= htmlspecialchars($row['nomcomplet']) ?></td>
        <td><?= htmlspecialchars($row['option']) ?></td>
        <td><?= htmlspecialchars($row['promotion']) ?></td>
        <td><?= htmlspecialchars($row['universite']) ?></td>
        <td><?= htmlspecialchars($row['annee_academique']) ?></td>
        <td>
          <a target="_blank" href="../uploads/photos/<?= htmlspecialchars($row['photo']) ?>">
            <img src="../uploads/photos/<?= htmlspecialchars($row['photo']) ?>" 
                 alt="Photo étudiant" class="img-thumbnail" width="50" height="80">
          </a>
        </td>
        <td class="text-center">
          <button 
            class="btn btn-sm btn-info text-white viewDetailsBtn"
            data-bs-toggle="modal" 
            data-bs-target="#etudiantModal"
            data-code="<?= htmlspecialchars($row['code']) ?>"
            data-nom="<?= htmlspecialchars($row['nomcomplet']) ?>"
            data-option="<?= htmlspecialchars($row['option']) ?>"
            data-promotion="<?= htmlspecialchars($row['promotion']) ?>"
            data-universite="<?= htmlspecialchars($row['universite']) ?>"
            data-annee="<?= htmlspecialchars($row['annee_academique']) ?>"
            data-photo="../uploads/photos/<?= htmlspecialchars($row['photo']) ?>"
          >
            <i class="fas fa-eye"></i> Voir
          </button>
        </td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>

<!-- Modal -->
<div class="modal fade" id="etudiantModal" tabindex="-1" aria-labelledby="etudiantModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="etudiantModalLabel"><i class="fas fa-user-graduate"></i> Informations de l'étudiant</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-4 text-center">
            <img id="modalPhoto" src="" alt="Photo étudiant" class="img-fluid rounded shadow-sm mb-3">
          </div>
          <div class="col-md-8">
            <ul class="list-group">
              <li class="list-group-item"><strong>Code :</strong> <span id="modalCode"></span></li>
              <li class="list-group-item"><strong>Nom complet :</strong> <span id="modalNom"></span></li>
              <li class="list-group-item"><strong>Option :</strong> <span id="modalOption"></span></li>
              <li class="list-group-item"><strong>Promotion :</strong> <span id="modalPromotion"></span></li>
              <li class="list-group-item"><strong>Université :</strong> <span id="modalUniversite"></span></li>
              <li class="list-group-item"><strong>Année académique :</strong> <span id="modalAnnee"></span></li>
            </ul>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div>

<!-- Script pour remplir le modal -->
<script>
  document.addEventListener("DOMContentLoaded", function() {
    const viewButtons = document.querySelectorAll(".viewDetailsBtn");
    viewButtons.forEach(btn => {
      btn.addEventListener("click", function() {
        document.getElementById("modalCode").textContent = this.dataset.code;
        document.getElementById("modalNom").textContent = this.dataset.nom;
        document.getElementById("modalOption").textContent = this.dataset.option;
        document.getElementById("modalPromotion").textContent = this.dataset.promotion;
        document.getElementById("modalUniversite").textContent = this.dataset.universite;
        document.getElementById("modalAnnee").textContent = this.dataset.annee;
        document.getElementById("modalPhoto").src = this.dataset.photo;
      });
    });
  });
</script>

        </div>
      <?php else: ?>
        <div class="alert alert-warning text-center fw-semibold shadow-sm">⚠️ Aucun résultat trouvé pour les critères saisis.</div>
      <?php endif; ?>
    <?php endif; ?>
  </main>

  <!-- FOOTER -->
  <footer class="bg-dark text-white text-center py-3 mt-auto">
    © <?= date('Y') ?> Ministère de l'Enseignement Supérieur et Universitaire – Tous droits réservés.
  </footer>

  <!-- JS AUTOCOMPLETE -->
  <script>
    $('#searchInput').on('input', function() {
      let val = $(this).val();
      let entries = val.split(',').map(v => v.trim()).filter(v => v.length > 0);
      $('#live-feedback').html('');

      entries.forEach(entry => {
        $.get('?live=1&q=' + encodeURIComponent(entry), function(data) {
          let feedback = JSON.parse(data);
          let html = `<div class="alert alert-secondary"><strong>🔎 Critère :</strong> ${entry}<br>`;
          if (feedback.length) {
            html += `<strong>✔️ Correspondances :</strong> ${feedback.join(', ')}</div>`;
          } else {
            html += `<em>❌ Aucun résultat pour ce critère</em></div>`;
          }
          $('#live-feedback').append(html);
        });
      });
    });
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
