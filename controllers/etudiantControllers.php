<?php

    include '../models/connexion.php';
    session_start();
    // ****************Login*******************
    if (isset($_POST['envoieconnect'])) {
        $code=$_POST['code'];
        $mpd=$_POST['mpd'];

        $requete="SELECT * FROM etudiant WHERE code='$code' AND mpd='$mpd'";
        $req=$pdo->query($requete);

        $userexist=$req->rowcount();

        if ($userexist==1) {
            $usersession=$req->fetch();
            $_SESSION['code']=$usersession['code'];
            $_SESSION['nomcomplet']=$usersession['nomcomplet'];
            $_SESSION['option']=$usersession['option'];
            $_SESSION['promotion']=$usersession['promotion'];
            header("location:dashboard-etudiant.php");
        }else{
            $erreur="Matricule ou Mot de passe incorrects!!";
        }
        
    }
// *****************Recherche enseignant*****************************
$universite=$_SESSION['universite'];
    if (isset($_GET['rech'])) {
        $id=$_GET['recherche'];
        $requete="SELECT * FROM etudiant WHERE code LIKE '%$id%' AND universite='$universite'";
    }else{
        $requete="SELECT * FROM etudiant WHERE universite='$universite'";
    }
    $req=$pdo->query($requete);

// Ajout------------******
    if (isset($_POST['envoie'])) {
        $code=htmlspecialchars($_POST['code']);
        $nomcomplet=htmlspecialchars($_POST['nomcomplet']);
        $sexe=htmlspecialchars($_POST['sexe']);
        $option=htmlspecialchars($_POST['option']);
        $promotion=htmlspecialchars($_POST['promotion']);
        $telephone=htmlspecialchars($_POST['telephone']);
        $annee_academique=htmlspecialchars($_POST['annee_academique']);
        $universite=$_SESSION['universite'];

        $annee_academique=htmlspecialchars($_POST['annee_academique']);
        $requete="INSERT INTO etudiant SET code='$code',nomcomplet='$nomcomplet',sexe='$sexe',telephone='$telephone',option='$option',promotion='$promotion',annee_academique='$annee_academique',universite='$universite'";
        $req=$pdo->query($requete)
        ?>
        <script>
            alert("Enregistrement effectué avec succès!!!!!")
           // window.open('../views/etudiant.php','_self')
        </script>
<?php
    }

// ********************* Fin Ajout******************************

// Suppression

if (isset($_GET['id'])) {
    $id=$_GET['id'];
    $requete="DELETE FROM etudiant WHERE id='$id'";
    $req=$pdo->query($requete);
    header('location:'.$_SERVER['HTTP_REFERER']);
}

// Edition de l'enseignant
if (isset($_GET['id2'])) {
    $id2=$_GET['id2'];
    $requete="SELECT * FROM etudiant WHERE code='$id2'";
    $req=$pdo->query($requete);
    $infoenseignant=$req->fetch();
    
    if (isset($_POST['envoie2'])) {
        $nomcomplet=htmlspecialchars($_POST['nomcomplet']);
        $sexe=htmlspecialchars($_POST['sexe']);
        $option=htmlspecialchars($_POST['option']);
        $promotion=htmlspecialchars($_POST['promotion']);
        $mdp=htmlspecialchars($_POST['mdp']);
        $annee_academique=htmlspecialchars($_POST['annee_academique']);

        $annee_academique=htmlspecialchars($_POST['annee_academique']);
        $requete="UPDATE etudiant SET nomcomplet='$nomcomplet',sexe='$sexe',option='$option',promotion='$promotion',mpd='$mdp',annee_academique='$annee_academique' WHERE code='$id2'";
        $req=$pdo->query($requete)
        ?>
        <script>
            alert("Modification effectuée avec succès!!!!!")
            window.open('../views/etudiants.php','_self')
        </script>
<?php
    }
}