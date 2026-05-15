<?php
session_start();
require_once "../config/connexion.php";

$panier = $_SESSION['panier'] ?? [];

if(empty($panier)){
    header("Location: panier.php");
    exit;
}

$total = 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Checkout</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f6f7fb;
    font-family:'Segoe UI', sans-serif;
}

.card{
    border:none;
    border-radius:18px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}
</style>
</head>

<body>

<div class="container mt-5">

<h2 class="fw-bold mb-4">💳 Validation commande</h2>

<div class="card p-4">

<form action="valider.php" method="POST">

    <input type="text" name="nom" class="form-control mb-3" placeholder="Nom complet" required>

    <input type="text" name="adresse" class="form-control mb-3" placeholder="Adresse" required>

    <input type="text" name="telephone" class="form-control mb-3" placeholder="Téléphone" required>

    <select class="form-control mb-3" name="paiement">
        <option>Carte bancaire</option>
        <option>Livraison</option>
    </select>

    <button class="btn btn-success w-100">
        Confirmer commande
    </button>

</form>

</div>

</div>

</body>
</html>