<?php
    session_start();
    include '../models/connexion.php';
     $universite=$_SESSION['universite'];
 if (isset($_GET['rech'])) {
        $id=$_GET['recherche'];

        $requete="SELECT * FROM promotion WHERE designation LIKE '%$id%' AND universite='$universite'";
    }else{
        $requete="SELECT * FROM promotion WHERE universite='$universite'";
    }
    $req=$pdo->query($requete);