<?php
session_start();

if(empty($_SESSION['panier'])){
    header("Location: panier.php");
    exit;
}

$_SESSION['panier'] = [];
?>

<!DOCTYPE html>
<html lang="fr">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Commande confirmée - MonoShop</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    background:#f6f7fb;
    font-family:'Segoe UI', sans-serif;
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}

/* CARD */
.confirm-card{
    width:420px;
    background:white;
    border:none;
    border-radius:20px;
    padding:40px;
    text-align:center;
    box-shadow:0 15px 40px rgba(0,0,0,0.08);
}

/* ICON */
.success-icon{
    width:80px;
    height:80px;
    background:#22c55e;
    color:white;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:40px;
    margin:auto;
    margin-bottom:20px;
}

/* TITLE */
.confirm-card h2{
    font-weight:700;
    color:#111827;
}

/* TEXT */
.confirm-card p{
    color:#6b7280;
    margin-bottom:25px;
}

/* BUTTON */
.btn-back{
    background:#2563eb;
    color:white;
    border:none;
    border-radius:12px;
    padding:12px;
    font-weight:600;
    width:100%;
    transition:0.3s;
}

.btn-back:hover{
    background:#1d4ed8;
}

</style>

</head>

<body>

<div class="card confirm-card">

    <!-- ICON -->
    <div class="success-icon">
        <i class="bi bi-check-lg"></i>
    </div>

    <!-- TITLE -->
    <h2>
        Commande confirmée
    </h2>

    <!-- TEXT -->
    <p>
        Merci pour votre achat 🎉<br>
        Votre commande a été validée avec succès.
    </p>

    <!-- BUTTON -->
    <a href="../index.php" class="btn btn-back">
        🛍 Retour à la boutique
    </a>

</div>

</body>
</html>