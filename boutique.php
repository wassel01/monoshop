<?php
session_start();
require_once "config/commandes.php";

$produits = afficher();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Boutique - MonoShop</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
body{
    background:#f6f7fb;
    font-family:'Segoe UI', sans-serif;
    display:flex;
    flex-direction:column;
    min-height:100vh;
}

/* CONTENU PRINCIPAL */
main{
    flex:1;
}

/* NAVBAR */
.navbar{
    background:white;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

/* CARTE PRODUIT */
.product-card{
    border:none;
    border-radius:16px;
    overflow:hidden;
    transition:0.3s;
    background:white;
}

.product-card:hover{
    transform:translateY(-6px);
    box-shadow:0 12px 25px rgba(0,0,0,0.1);
}


/* FOOTER */
footer{
    margin-top:auto;
}
</style>
</head>

<body>

<!-- MENU -->
<?php include "includes/menu.php"; ?>

<!-- CONTENU -->
<main>

<div class="container mt-4">
    <h2 class="fw-bold">Boutique</h2>
</div>

<div class="container mt-3">

<div class="row">

<?php foreach($produits as $p): ?>

<div class="col-md-4 mb-4">

    <div class="card product-card">

        <img src="<?= $p['image'] ?>" alt="produit">

        <div class="p-3">

            <h5 class="fw-bold">
                <?= htmlspecialchars($p['nom']) ?>
            </h5>

            <p class="text-muted">
                <?= substr($p['description'],0,80) ?>...
            </p>

            <h4 class="text-success">
                <?= $p['prix'] ?> DT
            </h4>

            <div class="d-flex gap-2 mt-2">

                <a href="produit.php?id=<?= $p['id'] ?>"
                   class="btn btn-outline-dark w-50">
                    Voir
                </a>

                <a href="panier/ajouter.php?id=<?= $p['id'] ?>"
                   class="btn btn-success w-50">
                    Ajouter
                </a>

            </div>

        </div>

    </div>

</div>

<?php endforeach; ?>

</div>

</div>

</main>

<!-- FOOTER (fixé en bas correctement) -->
<footer class="bg-dark text-white text-center p-4">
    © <?= date("Y") ?> MonoShop - Tous droits réservés
</footer>

</body>
</html>