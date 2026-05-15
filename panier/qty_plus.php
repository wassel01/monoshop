<?php
session_start();

$key = $_GET['key'];

if(isset($_SESSION['panier'][$key])){
    $_SESSION['panier'][$key]['qty']++;
}

header("Location: panier.php");
exit;