<?php
session_start();

$key = $_GET['key'] ?? null;

if(isset($_SESSION['panier'][$key])){
    unset($_SESSION['panier'][$key]);
    $_SESSION['panier'] = array_values($_SESSION['panier']);
}

header("Location: panier.php");
exit;
?>