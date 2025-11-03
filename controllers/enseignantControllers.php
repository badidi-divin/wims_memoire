<?php

    include '../models/connexion.php';
    session_start();
// *************************Authenticité******************************
if (isset($_POST['envoieconnect'])) {
    $code=htmlspecialchars($_POST['code']);
    $mdp=htmlspecialchars($_POST['mpd']);

    $requete="SELECT * FROM enseignant WHERE matricule='$code' AND mdp='$mdp'";
    $req=$pdo->query($requete);

    $userexist=$req->rowcount();

    if ($userexist==1) {
        $usersession=$req->fetch();
        $_SESSION['matricule']=$usersession['matricule'];
        $_SESSION['nom']=$usersession['nom'];
        $_SESSION['prenom']=$usersession['prenom'];
        $_SESSION['role']=$usersession['grade'];
        $_SESSION['phone']=$usersession['telephone'];
        header("location:dashboard.php");
    }else{
        $erreur="Matricule ou Mot de passe incorrects!!";
    }
}



// ******************* Fin********************************
// *****************Recherche enseignant*****************************
    if (isset($_GET['rech'])) {
        $id=$_GET['recherche'];
        $requete="SELECT * FROM enseignant WHERE matricule LIKE '%$id%'";
    }else{
        $requete="SELECT * FROM enseignant";
    }
    $req=$pdo->query($requete);

// Ajout------------******
    
// ********************* Fin Ajout******************************

// Suppression

if (isset($_GET['id'])) {
    $id=$_GET['id'];
    $requete="DELETE FROM enseignant WHERE matricule='$id'";
    $req=$pdo->query($requete);
    header('location:'.$_SERVER['HTTP_REFERER']);
}

// Edition de l'enseignant
if (isset($_GET['id2'])) {
    $id2=$_GET['id2'];
    $requete="SELECT * FROM enseignant WHERE matricule='$id2'";
    $req=$pdo->query($requete);
    $infoenseignant=$req->fetch();
    
    if (isset($_POST['envoie2'])) {
        
        $nom=htmlspecialchars($_POST['nom']);
        $prenom=htmlspecialchars($_POST['prenom']);

        $email=htmlspecialchars($_POST['email']);

        $mdp=htmlspecialchars($_POST['password']);

        $requete="UPDATE enseignant SET nom='$nom',prenom='$prenom',email='$email',mdp='$mdp' WHERE matricule='$id2'";
        $req=$pdo->query($requete)
        ?>
        <script>
            alert("Modification effectuée avec succès!!!!!")
            window.open('../views/gestion_utilisateurs.php','_self')
        </script>
<?php
    }
}