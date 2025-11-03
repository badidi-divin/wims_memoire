<?php 
session_start(); 
include '../models/connexion.php';

$code = $_SESSION['code'];
$cours = isset($_GET['cours']) ? htmlspecialchars($_GET['cours']) : '';
$date = isset($_GET['date']) ? htmlspecialchars($_GET['date']) : '';

$where = "code_etudiant='$code'";
if (!empty($cours)) {
    $where .= " AND cle IN (SELECT id FROM presence WHERE cours LIKE '%$cours%')";
}
if (!empty($date)) {
    $where .= " AND DATE(dates) = '$date'";
}

$requete2 = "SELECT * FROM presence_etudiant WHERE $where ORDER BY dates DESC";
$req = $pdo->query($requete2);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tableau de bord - Gestion de présence</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body { background-color: #f8f9fa; overflow-x: hidden; }
    .sidebar { height: 100vh; position: fixed; left: 0; top: 0; width: 250px; background-color: #343a40; padding-top: 20px; overflow-y: auto; z-index: 999; }
    .sidebar .sidebar-header { text-align: center; margin-bottom: 30px; color: white; }
    .sidebar .sidebar-header i { font-size: 2.5rem; margin-bottom: 10px; color: #ffc107; }
    .sidebar a { color: white; padding: 15px 20px; display: block; text-decoration: none; }
    .sidebar a:hover { background-color: #495057; }
    .dashboard { margin-left: 260px; padding: 30px; }
    .card { margin-bottom: 20px; }
    .table-enseignant { background-color: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); padding: 20px; }
    .table thead th { background-color: #343a40; color: white; white-space: nowrap; }
    .table td { white-space: nowrap; vertical-align: middle; }
    .btn i { margin-right: 5px; }
    .actions a { margin: 0 5px; }
    @media (max-width: 768px) {
      .sidebar { transform: translateX(-260px); }
      .sidebar.active { transform: translateX(0); }
      .dashboard { margin-left: 0; padding: 80px 20px 20px 20px; }
      #mobile-menu-toggle { display: block; }
    }
    #mobile-menu-toggle { display: none; position: fixed; top: 10px; left: 10px; z-index: 1000; background-color: #343a40; color: white; border: none; padding: 10px 15px; border-radius: 5px; }
  </style>
</head>
<body>

  <button id="mobile-menu-toggle"><i class="fas fa-bars"></i></button>
  <?php include 'menu.php'; ?>

  <div class="dashboard">
    <div class="row">
      <div class="col-12 table-enseignant">
        <h4 class="mb-3">LISTE DE PRÉSENCE DE <?= $_SESSION['nomcomplet']; ?>
          <a onclick='window.print()' class="btn btn-primary"><i class="fas fa-print"></i> Imprimer</a>
        </h4>

        <!-- ✅ Formulaire de recherche -->
        <form method="GET" class="row g-3 mb-4">
          <div class="col-md-4">
            <input type="text" name="cours" class="form-control" placeholder="Rechercher par cours" value="<?= $cours ?>">
          </div>
          <div class="col-md-4">
            <input type="date" name="date" class="form-control" value="<?= $date ?>">
          </div>
          <div class="col-md-4">
            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> Rechercher</button>
          </div>
        </form>

        <!-- ✅ Bouton Capturer Présence -->
        <?php
        $today = date('Y-m-d');
        $now = date('H:i:s');
        $verif = $pdo->query("SELECT * FROM presence WHERE '$now' BETWEEN heure_debut AND heure_fin AND DATE(dates) = '$today'");
        if ($verif->rowCount() > 0) {
          $coursActuel = $verif->fetch();
          echo '<a href="capture_presence.php?id=' . $coursActuel['id'] . '" class="btn btn-success mb-3"><i class="fas fa-check"></i> Capturer ma présence</a>';
        }
        ?>

        <!-- ✅ Tableau -->
        <div class="table-responsive">
          <table class="table table-striped table-bordered">
            <thead>
              <tr>
                <th>#</th>
                <th>Code_Etudiant</th>
                <th>IDPresence</th>
                <th>Région</th>
                <th>Détails</th>
                <th>Date</th>
                <th>Voir Détail</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($et1 = $req->fetch()) { 
                $id = $et1['cle'];
                $requete = "SELECT * FROM presence WHERE id='$id'";
                $req2 = $pdo->query($requete);
                $et = $req2->fetch();
              ?>
                <tr>
                  <td><?= $et1['id']; ?></td>
                  <td><?= $et1['code_etudiant']; ?></td>
                  <td><?= $et1['cle']; ?></td>
                  <td><?= $et1['region']; ?></td>
                  <td><?= $et1['details']; ?></td>
                  <td><?= $et1['dates']; ?></td>
                  <td>
                    <a href="#" 
                      class="btn btn-success" 
                      data-bs-toggle="modal" 
                      data-bs-target="#detailModal"
                      data-cours="<?= htmlspecialchars($et['cours']) ?>"
                      data-heure_debut="<?= htmlspecialchars($et['heure_debut']) ?>"
                      data-heure_fin="<?= htmlspecialchars($et['heure_fin']) ?>"
                      data-option="<?= htmlspecialchars($et['option']) ?>"
                      data-promotion="<?= htmlspecialchars($et['promotion']) ?>">
                      Voir le détail
                    </a>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- ✅ Modale de détail -->
  <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Détail de la présence</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          <p><strong>Cours :</strong> <span id="modalCours"></span></p>
          <p><strong>Heure début :</strong> <span id="modalHeureDebut"></span></p>
          <p><strong>Heure fin :</strong> <span id="modalHeureFin"></span></p>
          <p><strong>Option :</strong> <span id="modalOption"></span></p>
          <p><strong>Promotion :</strong> <span id="modalPromotion"></span></p>
        </div>
      </div>
    </div>
  </div>

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var detailModal = document.getElementById('detailModal');
      detailModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        document.getElementById('modalCours').textContent = button.getAttribute('data-cours');
        document.getElementById('modalHeureDebut').textContent = button.getAttribute('data-heure_debut');
        document.getElementById('modalHeureFin').textContent = button.getAttribute('data-heure_fin');
        document.getElementById('modalOption').textContent = button.getAttribute('data-option');
        document.getElementById('modalPromotion').textContent = button.getAttribute('data-promotion');
      });
    });
  </script>
</body>
</html>
