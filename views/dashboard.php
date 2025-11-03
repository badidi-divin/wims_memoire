<?php
session_start();
// Connexion à la base de données
$host = 'localhost';
$dbname = 'wims';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
// Requêtes pour les totaux
$totalEtudiants = $pdo->query("SELECT COUNT(*) FROM etudiant")->fetchColumn();
$totalEnseignants = $pdo->query("SELECT COUNT(*) FROM enseignant")->fetchColumn();

$totalClasses = $pdo->query("SELECT COUNT(*) FROM promotion")->fetchColumn();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Gestion de Frais</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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

<!-- Menu hamburger pour mobile -->
<button id="mobile-menu-toggle">
    <i class="fas fa-bars"></i>
</button>

<!-- Sidebar menu -->
<?php include 'menu.php'; ?>

<!-- Dashboard content -->
<div class="dashboard">
    <h2 class="mb-4">Tableau de Bord, <span class="float-end">Bienvenue <?= $_SESSION['matricule']; ?></span></h2>

    <div class="row">
      
        <!-- Enseignants -->
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-chalkboard-teacher"></i> Utilisateurs</h5>
                    <p class="card-text fs-3"><?php echo $totalEnseignants; ?></p>
                </div>
            </div>
        </div>

    
     
    </div>
</div>


<!-- Script pour le menu hamburger -->
<script>
    const toggleBtn = document.getElementById('mobile-menu-toggle');
    const sidebar = document.getElementById('sidebar');

    toggleBtn.addEventListener('click', () => {
        sidebar.classList.toggle('active');
    });
</script>

</body>
</html>
