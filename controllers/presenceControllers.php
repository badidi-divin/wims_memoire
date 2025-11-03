<?php 

    include '../models/connexion.php';
// *****************Recherche enseignant*****************************
    $nom=$_SESSION['nom']." ".$_SESSION['prenom'];
    if (isset($_GET['rech'])) {
       
        $id=$_GET['recherche'];
        $requete="SELECT * FROM presence WHERE cours LIKE '%$id%'";
    }else{
        $requete="SELECT * FROM presence WHERE professeur='$nom'";
    }
    $req=$pdo->query($requete);

    // Suppression
    if (isset($_GET['id3'])){
        $id3=$_GET['id3'];
        if (isset($_GET['recherche'])) {
            $requete2="SELECT * FROM presence_etudiant WHERE cle='$id3' AND code_etudiant LIKE '%$id%'";
        }else{
        $requete2="SELECT * FROM presence_etudiant WHERE cle='$id3'  ORDER BY code_etudiant ASC";
    }
    $req=$pdo->query($requete2);
    }
    
if (isset($_GET['id'])) {
    $id=$_GET['id'];
    $requete="DELETE FROM presence WHERE id='$id'";
    $req=$pdo->query($requete);
    header('location:'.$_SERVER['HTTP_REFERER']);
}

// Edition de l'enseignant
if (isset($_GET['id2'])) {
    $id2=$_GET['id2'];
    $requete="SELECT * FROM presence WHERE id='$id2'";
    $req=$pdo->query($requete);
    $infoenseignant=$req->fetch();
    
    if (isset($_POST['save2'])) {
       //Lecture des données saisie par le user
    $cours=htmlspecialchars($_POST['cours']);
    $promotion=htmlspecialchars($_POST['promotion']);
    $option=htmlspecialchars($_POST['option']);
    $annee_academique=date('Y');
    $Heure_debut=htmlspecialchars($_POST['Heure_debut']);
    $Heure_Fin=htmlspecialchars($_POST['Heure_Fin']);
    $enseignant=$_SESSION['matricule'];
    $code=md5($cours.$Heure_debut.$Heure_Fin.date("d:m:Y"));

            //Création de l'objet prepare et envoie de la requête
            $ps=$pdo->prepare("UPDATE presence SET cours=?,heure_debut=?,heure_fin=?,option=?,promotion=?,annee_academique=?,codebar=?,professeur=?,dates=? WHERE id=?");
                //Pour bien recupere les données on crée un table de parametre
                $params=array($cours,$Heure_debut,$Heure_Fin,$option,$promotion,$annee_academique,$code,$enseignant,date("Y-m-d"),$id2);
                //Execution de la requête par leur paramètre en ordre 
                $ps->execute($params);
                // Pour recuperer l'id du user
                ?>
                <script type="text/javascript">
                    alert('Modification effectuée avec succès!')
                </script>
                <script>
                    window.open('creer_presence.php','_self')
                </script>
                <?php

                exit();	
        }
				
}

if (isset($_POST['save'])) {
    //Lecture des données saisie par le user
   $cours=htmlspecialchars($_POST['cours']);
   $promotion=htmlspecialchars($_POST['promotion']);
   $option=htmlspecialchars($_POST['option']);
   $annee_academique=date('Y');
   $Heure_debut=htmlspecialchars($_POST['Heure_debut']);
   $Heure_Fin=htmlspecialchars($_POST['Heure_Fin']);
   $enseignant=$_SESSION['nom']." ".$_SESSION['prenom'];
   $code=md5($cours.$Heure_debut.$Heure_Fin.date("d:m:Y"));

  		   //Création de l'objet prepare et envoie de la requête
		   $ps=$pdo->prepare("INSERT INTO presence(cours,heure_debut,heure_fin,option,promotion,annee_academique,codebar,professeur,dates)VALUES(?,?,?,?,?,?,?,?,?)");
		    //Pour bien recupere les données on crée un table de parametre
		    $params=array($cours,$Heure_debut,$Heure_Fin,$option,$promotion,$annee_academique,$code,$enseignant,date("Y-m-d"));
		    //Execution de la requête par leur paramètre en ordre 
		    $ps->execute($params);
			// Pour recuperer l'id du user
			?>
			<script type="text/javascript">
				alert('Enregistrement effectuée avec succès!')
			</script>
			<script>
				window.open('creer_presence.php','_self')
			</script>
			<?php

			exit();	
				
	
	}