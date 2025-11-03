<?php

    include '../models/connexion.php';
// *****************Recherche enseignant*****************************
    if (isset($_GET['rech'])) {
        $id=$_GET['recherche'];
        $requete="SELECT * FROM frais WHERE libelle LIKE '%$id%'";
    }else{
        $requete="SELECT * FROM frais ORDER BY libelle ASC";
    }
    $req=$pdo->query($requete);

// Ajout------------******
    if (isset($_POST['save'])) {
        $libelle=htmlspecialchars($_POST['libelle']);
        $montant=htmlspecialchars($_POST['montant']);
        $promotion=htmlspecialchars($_POST['promotion']);
        $annee_academique=htmlspecialchars($_POST['annee_academique']);
        $date_limite=htmlspecialchars($_POST['date_limite']);

        $requete="INSERT INTO frais SET libelle='$libelle',montant='$montant',promotion_id='$promotion',annee_academique='$annee_academique',date_limite='$date_limite'";
        $req=$pdo->query($requete)
        ?>
        <script>
            alert("Enregistrement effectué avec succès!!!!!")
            window.open('../views/frais.php','_self')
        </script>
<?php
    }

// ********************* Fin Ajout******************************

// Suppression

if (isset($_GET['id'])) {
    $id=$_GET['id'];
    $requete="DELETE FROM frais WHERE id='$id'";
    $req=$pdo->query($requete);
    header('location:'.$_SERVER['HTTP_REFERER']);
}

// Edition de l'enseignant
if (isset($_GET['id2'])) {
    $id2=$_GET['id2'];
    $requete="SELECT * FROM frais WHERE id='$id2'";
    $req=$pdo->query($requete);
    $infoenseignant=$req->fetch();
    
    if (isset($_POST['save2'])) {
        
       $libelle=htmlspecialchars($_POST['libelle']);
        $montant=htmlspecialchars($_POST['montant']);
        $promotion=htmlspecialchars($_POST['promotion']);
        $annee_academique=htmlspecialchars($_POST['annee_academique']);
        $date_limite=htmlspecialchars($_POST['date_limite']);

        $requete="UPDATE frais SET libelle='$libelle',montant='$montant',promotion_id='$promotion',annee_academique='$annee_academique',date_limite='$date_limite' WHERE id='$id2'";
        $req=$pdo->query($requete)
        ?>
        <script>
            alert("Modification effectuée avec succès!!!!!")
            window.open('../views/frais.php','_self')
        </script>
<?php
    }
}