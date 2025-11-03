<?php 
session_start(); 
include '../controllers/presenceetudiant.php';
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
     
    </h2>

    <div class="row">
      <div class="col-12 table-enseignant">
        <h4 class="mb-3">
          Fiche des Présences de L'Etudiant
         
        </h4>

        <div class="table-responsive">
        <table class="table table-striped">
								<thead>
									<tr>
										<th>Marquer_Presence</th>
										<th>Cours</th>
										<th>Heure_debut</th>
										<th>Heure_Fin</th>
										<th>Enseignant</th>
										<th>Dates</th>
									</tr>
								</thead>
								<tbody>
									<?php while ($et=$req->fetch()){?>
									
										<tr>
											<td>
												<?php 
												$requiser=$pdo->prepare("SELECT * FROM presence_etudiant WHERE code_etudiant=? AND cle=?");
												$requiser->execute(array($_SESSION['code'],$et['id']));
												// rowCount permet de compter le nombre saisie par le user
												$userexist=$requiser->rowCount();
												if ($userexist==1) {
													?>						
													<p>Vous êtes present(e)</p>
												<?php }else{?>
                                                    
													<a href="#" class="btn btn-success ajouter-presence" data-id="<?= $et['id'] ?>">Ajouter</a>
												<?php }
												 ?>
											</td>
											<td><?php  echo($et['cours'])?></td>
											<td><?php  echo($et['heure_debut'])?></td>
											<td><?php  echo($et['heure_fin'])?></td>
											<td><?php  echo($et['professeur'])?></td>
											<td><?php  echo($et['dates'])?></td>
										</tr>
									</a>
									<?php
			
									 } ?>	
								</tbody>
							</table>
        </div>
      </div>
    </div>
  </div>
  <script>
document.querySelectorAll('.ajouter-presence').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const idUser = this.dataset.id;

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                const latitude = position.coords.latitude;
                const longitude = position.coords.longitude;

                fetch("ajouter-presencenew.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded"
                    },
                    body: "idUser=" + encodeURIComponent(idUser) +
                          "&latitude=" + encodeURIComponent(latitude) +
                          "&longitude=" + encodeURIComponent(longitude)
                })
                .then(response => response.text())
                .then(result => {
                    if (result.trim() === "success") {
                        alert("Votre présence a été ajoutée avec succès !");
                        location.reload(); // ou rediriger si besoin
                    } else {
                        alert("Erreur : " + result);
                    }
                });
            }, function(error) {
                alert("La géolocalisation a échoué : " + error.message);
            });
        } else {
            alert("Votre navigateur ne supporte pas la géolocalisation.");
        }
    });
});
</script>

</body>
</html>
