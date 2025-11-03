<?php
      include '../controllers/etudiantControllers.php';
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
    <?php include 'menu-universite.php'; ?>

    <!-- Dashboard content -->
    <div class="dashboard"> 
  
    <div class="row">
        <div class="col-12 table-enseignant">
            <h4 class="mb-3">Liste des étudiants <a href="ajout-etudiant.php" class="btn btn-success"><i class="fas fa-plus me-2"></i>Ajouter</a> <a href="imprimer-etudiant.php" class="btn btn-primary"><i class="fas fa-print me-2"></i>Impression</a></h4>

            <!-- Formulaire de recherche -->
            <form method="GET" class="mb-3">
                <div class="input-group">
                    <input type="text" name="recherche" class="form-control" placeholder="Rechercher un étudiant par code..." value="<?php echo isset($_GET['recherche']) ? htmlspecialchars($_GET['recherche']) : ''; ?>">
                    <button type="submit" class="btn btn-primary" name='rech'><i class="fas fa-search"></i>Recherche</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Nom Complet</th>
                            <th>Sexe</th>
                            <th>Option</th>
                            <th>Promotion</th>
                    
                            <th>Année_Academique</th>
                            <th>Universite</th>
                            <th>Dates</th>
                            <th>Photos</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($enseignantdata=$req->fetch()){ ?>
                            <tr>
                            <td><?php echo $enseignantdata['code']; ?></td>
                            <td><?php echo $enseignantdata['nomcomplet']; ?></td>
                            <td><?php echo $enseignantdata['sexe']; ?></td>
                            <td><?php echo $enseignantdata['option']; ?></td>
                            <td><?php echo $enseignantdata['promotion']; ?></td>
                          
                            <td><?php echo $enseignantdata['annee_academique']; ?></td>
                            <td><?php echo $enseignantdata['universite']; ?></td>
                            <td><?php echo $enseignantdata['dates']; ?></td>
                            <td><a  target="_blank" href="../uploads/photos/<?php echo $enseignantdata['photo']; ?>"><img src="../uploads/photos/<?php echo $enseignantdata['photo']; ?>" width="40px" height="60px" alt=""></a></td>
                            <td><a onclick="return confirm('Etes-vous sûr?????')" href="../controllers/etudiantControllers.php?id=<?php echo $enseignantdata['id']; ?>" class="btn btn-danger"><i class="fas fa-trash me-2"></i></a><a class="btn btn-success" href="carte-etudiant.php?id=<?php echo $enseignantdata['id']; ?>">Carte</a></td>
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
