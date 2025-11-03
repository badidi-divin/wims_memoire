<?php
        include '../models/connexion.php';
   $id=$_GET['id'];
    $requete="DELETE FROM paiement WHERE id_paiement='$id'";
    $req=$pdo->query($requete);
    header('location:'.$_SERVER['HTTP_REFERER']);