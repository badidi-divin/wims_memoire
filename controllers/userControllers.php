<?php
    session_start();
    include '../models/connexion.php';

    if (isset($_POST['envoie'])) {
        $matricule=$_POST['matricule'];
        $password=md5($_POST['password']);

        $requete="SELECT * FROM user WHERE matricule='$matricule' AND password='$password'";
        $req=$pdo->query($requete);

        $userexist=$req->rowcount();

        if ($userexist==1) {
            $usersession=$req->fetch();
            $_SESSION['matricule']=$usersession['matricule'];
            $_SESSION['role']=$usersession['role'];
            header("location:dashboard.php");
        }else{
            $erreur="Matricule ou Mot de passe incorrects!!";
        }
    }