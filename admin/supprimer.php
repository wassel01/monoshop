<?php
session_start();
require_once "../config/commandes.php";

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

if(isset($_GET['id'])){

    supprimer($_GET['id']);
}

header("Location: afficher.php");
exit;
?>