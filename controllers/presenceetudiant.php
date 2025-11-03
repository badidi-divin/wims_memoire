<?php 

    include '../models/connexion.php';
// *****************Recherche enseignant*****************************
    if (isset($_GET['rech'])) {
        $id=$_GET['recherche'];
        $requete="SELECT * FROM presence WHERE etat=1 LIKE '%$id%'";
    }else{
        $requete="SELECT * FROM presence WHERE etat=1 ORDER BY id ASC";
    }
    $req=$pdo->query($requete);