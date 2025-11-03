<?php session_start(); 
      include '../controllers/coursControllers.php';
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
        <div align="center">
            <h2>LISTE DES FRAIS DE L'ISPT-KIN</h2>
            <img src="../ressources/img/ispt.jpeg" width="30px" height="40px" alt="">
        </div>
            <div class="table-responsive">
            <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Libellé</th>
                            <th>Montant($)</th>
                            <th>Promotion</th>
                            <th>Année_Academique</th>
                            <th>Date_Limite</th>
                 
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($enseignantdata=$req->fetch()){ ?>
                            <tr>
                            <td><?php echo $enseignantdata['id']; ?></td>
                            <td><?php echo $enseignantdata['libelle']; ?></td>
                            <td><?php echo $enseignantdata['montant']; ?></td>
                            <td><?php 
                            $id_promo=$enseignantdata['promotion_id'];
                            $sql="SELECT * FROM promotion WHERE id='$id_promo'";
                            $req=$pdo->query($sql);
                            $userinfo=$req->fetch();
                            echo $userinfo['designation']; ?></td>
                            <td><?php echo $enseignantdata['annee_academique']; ?></td>
                            <td><?php echo $enseignantdata['date_limite']; ?></td>
                           
                        </tr>
                        <?php } ?>
                       
                        
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        window.onload = function() {
            window.print();
        };
    </script>

</body>
</html>
