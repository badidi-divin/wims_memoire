<?php session_start(); 
      include '../controllers/paiementControllers.php';

      $conditions = [];
$params = [];

if (!empty($_GET['id_paiement'])) {
    $conditions[] = "id_paiement LIKE :id_paiement";
    $params[':id_paiement'] = '%' . $_GET['id_paiement'] . '%';
}

if (!empty($_GET['etudiant'])) {
    $conditions[] = "etudiant LIKE :etudiant";
    $params[':etudiant'] = '%' . $_GET['etudiant'] . '%';
}

if (!empty($_GET['type_frais'])) {
    $conditions[] = "type_frais LIKE :type_frais";
    $params[':type_frais'] = '%' . $_GET['type_frais'] . '%';
}

if (!empty($_GET['a_payer'])) {
    $conditions[] = "a_payer = :a_payer";
    $params[':a_payer'] = $_GET['a_payer'];
}

if (!empty($_GET['date_paiement'])) {
    $conditions[] = "date_paiement = :date_paiement";
    $params[':date_paiement'] = $_GET['date_paiement'];
}

$requete = "SELECT * FROM paiement";
if ($conditions) {
    $requete .= " WHERE " . implode(" AND ", $conditions);
}
$requete .= " ORDER BY date_paiement DESC";

$stmt = $pdo->prepare($requete);
$stmt->execute($params);
$req = $stmt;

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Gestion de Frais Academique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            background-color: #343a40;
            padding-top: 20px;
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
            font-size: 1rem;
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
        .table th {
            background-color: #343a40;
            color: white;
        }
        <style>
        body {
            background-color: #f8f9fa;
            overflow-x: hidden;
        }

        /* Sidebar styles */
        .sidebar {
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            background-color: #343a40;
            padding-top: 20px;
            overflow-y: auto;
            transition: all 0.3s ease-in-out;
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
            font-size: 1rem;
        }

        .sidebar a:hover {
            background-color: #495057;
        }

        .scroll-indicator {
            position: absolute;
            bottom: 10px;
            width: 100%;
            text-align: center;
            color: #fff;
        }

        /* Dashboard content */
        .dashboard {
            margin-left: 260px;
            padding: 30px;
        }

        .card {
            margin-bottom: 20px;
        }

        /* Mobile menu */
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

        /* Scrollbar style */
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background-color: #6c757d;
            border-radius: 4px;
        }

        .sidebar {
            scrollbar-width: thin;
        }
    
    </style>
</head>
<body>
    <button id="mobile-menu-toggle">
        <i class="fas fa-bars"></i>
    </button>
    <!-- Sidebar menu -->
    <?php include 'menu-banque.php'; ?>

    <!-- Dashboard content -->
    <div class="dashboard"> 
    <div class="row">
        <div class="col-12 table-enseignant">
            <h4 class="mb-3">Liste des Paiments des Etudiants</h4>

            <!-- Formulaire de recherche -->
           <form method="GET" class="mb-3">
    <div class="row g-2">
        <div class="col-md">
            <input type="text" name="id_paiement" class="form-control" placeholder="ID Paiement" value="<?= $_GET['id_paiement'] ?? '' ?>">
        </div>
        <div class="col-md">
            <input type="text" name="etudiant" class="form-control" placeholder="Nom Étudiant" value="<?= $_GET['etudiant'] ?? '' ?>">
        </div>
        <div class="col-md">
            <input type="text" name="type_frais" class="form-control" placeholder="Type de Frais" value="<?= $_GET['type_frais'] ?? '' ?>">
        </div>
        <div class="col-md">
            <input type="text" name="a_payer" class="form-control" placeholder="Montant Payé" value="<?= $_GET['a_payer'] ?? '' ?>">
        </div>
        <div class="col-md">
            <input type="date" name="date_paiement" class="form-control" value="<?= $_GET['date_paiement'] ?? '' ?>">
        </div>
        <div class="col-md-auto">
            <button type="submit" class="btn btn-primary" name="rech">
                <i class="fas fa-search"></i> Rechercher
            </button>
        </div>
            <div class="mb-3 d-flex gap-2">
     
        <a href="export_pdf_paiements.php?<?= http_build_query($_GET); ?>" class="btn btn-danger">
            <i class="fas fa-file-pdf me-1"></i> Exporter en PDF
        </a>
    </div>

    </div>
</form>


            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Etudiant</th>
                            <th>Type_Frais</th>
                            <th>Frais($)</th>
                            <th>Montant Payer($)</th>
                            <th>Reste($)</th>
                            <th>Etat</th>
                            <th>date_paiement</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($enseignantdata=$req->fetch()){ ?>
                            <tr>
                            <td><?php echo $enseignantdata['id_paiement']; ?></td>
                            <td><?php echo $enseignantdata['etudiant']; ?></td>
                            <td><?php echo $enseignantdata['type_frais']; ?></td>
                            <td><?php echo $enseignantdata['frais']; ?></td>
                            <td><?php echo $enseignantdata['a_payer']; ?></td>
                            <td><?php echo $enseignantdata['reste']; ?></td>
                            <td>
                                <?php if ($enseignantdata['etat'] == 1): ?>
                                    <span class="badge bg-success">✔️ En ordre</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">❌ Pas en ordre</span>
                                <?php endif; ?>
                            </td>

                            <td><?php echo $enseignantdata['date_enreg']; ?></td>
                      <td>
    <?php if ($enseignantdata['etat'] == 0): ?>
        <!-- Bouton pour valider si non encore validé -->
        <a href="etat_paiement.php?action=valider&id=<?= $enseignantdata['id_paiement']; ?>" 
           class="btn btn-success me-2">
            ✅ Valider
        </a>
    <?php elseif ($enseignantdata['etat'] == 1): ?>
        <!-- Bouton pour rejeter si déjà validé -->
        <a href="etat_paiement.php?action=rejeter&id=<?= $enseignantdata['id_paiement']; ?>" 
           class="btn btn-warning me-2">
            ❌ Rejeter
        </a>
    <?php endif; ?>

    <!-- Bouton de suppression avec confirmation -->
    <a href="../controllers/paiementControllers.php?id=<?= $enseignantdata['id_paiement']; ?>" 
       onclick="return confirm('Êtes-vous sûr de vouloir annuler ce paiement ?')" 
       class="btn btn-danger">
        🗑️ Supprimer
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

</body>
</html>
