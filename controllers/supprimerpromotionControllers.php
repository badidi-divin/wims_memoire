<?php
        include '../models/connexion.php';
   $id=$_GET['id'];
    $requete="DELETE FROM promotion WHERE id='$id'";
    $req=$pdo->query($requete);
    header('location:'.$_SERVER['HTTP_REFERER']);