<?php
session_start();

$key = $_GET['key'];

if(isset($_SESSION['panier'][$key])){

    $_SESSION['panier'][$key]['qty']--;

    if($_SESSION['panier'][$key]['qty'] <= 0){
        unset($_SESSION['panier'][$key]);
        $_SESSION['panier'] = array_values($_SESSION['panier']);
    }
}

header("Location: panier.php");
exit;