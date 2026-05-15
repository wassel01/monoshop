<?php
session_start();
require_once "config/commandes.php";

$q = $_GET['q'] ?? '';
$produits = [];

if (!empty($q)) {
    $all = afficher();

    foreach ($all as $p) {
        if (stripos($p['nom'], $q) !== false) {
            $produits[] = $p;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Recherche</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
body{
    background:#f6f7fb;
    font-family:'Segoe UI', sans-serif;
}

.product-card{
    border:none;
    border-radius:18px;
    overflow:hidden;
    transition:0.3s;
    background:white;
}

.product-card:hover{
    transform:translateY(-6px);
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

.product-card img{
    height:200px;
    object-fit:cover;
}
</style>
</head>

<body>

<?php include __DIR__ . "/includes/menu.php"; ?>

<div class="container mt-4">

<h3 class="mb-4">
    🔎 Résultats pour : "<?= htmlspecialchars($q) ?>"
</h3>

<div class="row">

<?php if(count($produits) > 0): ?>

    <?php foreach($produits as $p): ?>

    <div class="col-md-4 mb-4">

        <div class="card product-card">

            <img src="<?= $p['image'] ?>" class="w-100">

            <div class="p-3">

                <h5><?= htmlspecialchars($p['nom']) ?></h5>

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

<?php else: ?>

    <div class="alert alert-warning text-center">
        Aucun produit trouvé 😕
    </div>

<?php endif; ?>

</div>

</div>

</body>
</html>