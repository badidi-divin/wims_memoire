<?php 
session_start(); 
include '../controllers/presenceControllers.php';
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
    body {
      background-color: #f8f9fa;
      overflow-x: hidden;
    }

    .sidebar {
      height: 100vh;
      position: fixed;
      left: 0;
      top: 0;
      width: 250px;
      background-color: #343a40;
      padding-top: 20px;
      overflow-y: auto;
      z-index: 999;
    }

    .sidebar .sidebar-header {
      text-align: center;
      margin-bottom: 30px;
      color: white;
    }

    .sidebar .sidebar-header i {
      font-size: 2.5rem;
      margin-bottom: 10px;
      color: #ffc107;
    }

    .sidebar a {
      color: white;
      padding: 15px 20px;
      display: block;
      text-decoration: none;
    }

    .sidebar a:hover {
      background-color: #495057;
    }

    .dashboard {
      margin-left: 260px;
      padding: 30px;
    }

    .card {
      margin-bottom: 20px;
    }

    .table-enseignant {
      background-color: white;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      padding: 20px;
    }

    .table thead th {
      background-color: #343a40;
      color: white;
      white-space: nowrap;
    }

    .table td {
      white-space: nowrap;
      vertical-align: middle;
    }

    .btn i {
      margin-right: 5px;
    }

    .actions a {
      margin: 0 5px;
    }

    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-260px);
      }

      .sidebar.active {
        transform: translateX(0);
      }

      .dashboard {
        margin-left: 0;
        padding: 80px 20px 20px 20px;
      }

      #mobile-menu-toggle {
        display: block;
      }
    }

    #mobile-menu-toggle {
      display: none;
      position: fixed;
      top: 10px;
      left: 10px;
      z-index: 1000;
      background-color: #343a40;
      color: white;
      border: none;
      padding: 10px 15px;
      border-radius: 5px;
    }
  </style>
</head>
<body>

  <button id="mobile-menu-toggle"><i class="fas fa-bars"></i></button>
  <?php include 'menu.php'; ?>

  <div class="dashboard">
    <h2 class="mb-4">Tableau de Bord 
      <span class="text-secondary float-end">
        Bienvenue <?php echo $_SESSION['matricule']." (".$_SESSION['role'].")"; ?>
      </span>
    </h2>

    <div class="row">
      <div class="col-12 table-enseignant">
        <h4 class="mb-3">
          PRESENCE UNIQUE
          
          <a href="imprimer-presence_unique.php?id3=<?php echo $_GET['id3']; ?>" class="btn btn-primary"><i class="fas fa-print"></i> Imprimer</a>
        </h4>

        <form method="GET" class="mb-3">
          <div class="input-group">
            <input type="text" name="recherche" class="form-control" placeholder="Rechercher un étudiant..." value="<?php echo isset($_GET['recherche']) ? htmlspecialchars($_GET['recherche']) : ''; ?>">
            <button type="submit" class="btn btn-primary" name="rech"><i class="fas fa-search"></i></button>
          </div>
        </form>

        <div class="table-responsive">
          <table class="table table-striped table-bordered">
            <thead>
              <tr>
                <th>#</th>
                <th>Code_Etudiant</th>
                <th>IDPresence</th>
                <th>Region</th>
                <th>Details</th>
                <th>Dates</th>
              </tr>
            </thead>
            <tbody>
              <?php while($et = $req->fetch()) { ?>
                <tr>
                  <td><?= $et['id']; ?></td>
                  <td><?= $et['code_etudiant']; ?></td>
                  <td><?= $et['cle']; ?></td>
                  <td><?= $et['region']; ?></td>
                  <td><?= $et['details']; ?></td>
                  <td><?= $et['dates']; ?></td>
                 
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
