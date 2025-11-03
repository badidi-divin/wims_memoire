<?php
    session_start();
    include '../models/connexion.php';

    if (isset($_POST['envoieconnect'])) {

        $matricule = $_POST['matricule'];
        $password = $_POST['mdp'];
        $universite = $_POST['universite'];

        // Requête sécurisée sans password_hash
        $stmt = $pdo->prepare("SELECT * FROM enseignant WHERE matricule = :matricule AND mdp = :mdp AND universite = :universite");
        $stmt->bindParam(':matricule', $matricule);
        $stmt->bindParam(':mdp', $password);
        $stmt->bindParam(':universite', $universite);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Connexion réussie
            $_SESSION['matricule'] = $user['matricule'];
            $_SESSION['nom'] = $user['nom'];
            $_SESSION['prenom'] = $user['prenom'];
            $_SESSION['universite'] = $user['universite'];

            header("Location: dashboard-universite.php");
            exit;
        } else {
            $erreur = "Matricule, mot de passe ou université incorrect.";
        }
    } 

    if (isset($_GET['delete_id'])) {
        include '../models/connexion.php';
        $id=$_GET['delete_id'];
        $requete="DELETE FROM fichier WHERE id='$id'";
        $req=$pdo->query($requete);
        header('location:'.$_SERVER['HTTP_REFERER']);
    }