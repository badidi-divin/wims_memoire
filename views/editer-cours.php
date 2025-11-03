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
        .panel {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            padding: 30px;
        }
        .panel .panel-header {
            font-size: 1.5rem;
            margin-bottom: 20px;
            text-align: center;
            color: #343a40;
        }
        .panel .panel-body {
            margin-top: 20px;
        }
        .panel .form-label {
            font-weight: bold;
        }
        .form-control {
            margin-bottom: 15px;
        }
        .btn-primary {
            width: 100%;
        }
    </style>
</head>
<body>
    <button id="mobile-menu-toggle">
        <i class="fas fa-bars"></i>
    </button>
    <!-- Sidebar menu -->
    <?php include 'menu.php'; ?>

    <!-- Dashboard content -->
    <div class="dashboard">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="panel">
                    <div class="panel-header">
                        <h3>Edition Frais</h3>
                    </div>

                    <div class="panel-body">
                    <form method="post" action="">
													
															
																 <div class="form-group">
								  									<label for="completename" style="font-size: 20px">Libellé:</label>
								            						<input type="text" name="libelle"  class="form-control" value="<?php echo $infoenseignant['libelle']; ?>" placeholder="Entrer le libellé">
								        						</div>
																 <div class="form-group">
								  									<label for="completename" style="font-size: 20px">Montant($):</label>
								            						<input type="number" name="montant" class="form-control" placeholder="Entrer le Montant" value="<?php echo $infoenseignant['montant']; ?>">
								        						</div>
														        <div class="form-group">
														            <label for="completename" style="font-size: 20px">Promotion</label>
																    <select name="promotion" class="form-control" autocomplete="off" required="required">
																		<?php
																			$ps=$pdo->prepare("SELECT * FROM promotion");
																			$ps->execute();
																			?>
																				<option value="">
																					-------Selectionner une Promotion-------
																				</option>
																			
																				<?php
																			while ($s=$ps->fetch(PDO::FETCH_OBJ)) {
																				?>
																				<option value="<?php echo $s->id; ?>">
																					<?php echo $s->designation; ?>
																				</option>
																				<?php
																			}

																		?>
																	</select>
																</div>
                                                                 <div class="form-group">
								  									<label for="completename" style="font-size: 20px">Année Academique:</label>
								            						<input type="text" name="annee_academique" value="<?php echo $infoenseignant['annee_academique']; ?>" class="form-control"  placeholder="xxxx-xxxx">
								        						</div>
                                                                 <div class="form-group">
								  									<label for="completename" style="font-size: 20px">Date Limite:</label>
								            						<input type="date" value="<?php echo $infoenseignant['date_limite']; ?>" name="date_limite" class="form-control" placeholder="xxxx-xxxx">
								        						</div>
																<div class="form-group mb-0">
																	<button type="submit" class="btn btn-primary btn btn-block btn-lg" name="save2">Editer</button>
																</div>
													</form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
