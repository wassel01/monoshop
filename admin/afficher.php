<?php
session_start();
require_once "../config/commandes.php";

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

$produits = afficher();
?>

<!DOCTYPE html>
<html lang="fr">
<head>

<meta charset="UTF-8">
<title>Produits</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/admin.css">

</head>

<body>
    <?php include("includes/header.php"); ?>

<?php include("includes/sidebar.php"); ?>

<div class="main-content">

    <div class="admin-card">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2 class="fw-bold">
                📦 Liste des Produits
            </h2>

            <a href="index.php"
               class="btn btn-primary">

                Ajouter

            </a>

        </div>

        <table class="table table-hover align-middle text-center">

            <thead class="table-dark">

                <tr>
                    <th>Image</th>
                    <th>Nom</th>
                    <th>Prix</th>
                    <th>Actions</th>
                </tr>

            </thead>

            <tbody>

                <?php foreach($produits as $p): ?>

                <tr>

                    <td>
                        <img src="../<?= $p['image'] ?>">
                    </td>

                    <td>
                        <?= $p['nom'] ?>
                    </td>

                    <td>
                        <?= $p['prix'] ?> DT
                    </td>

                    <td>

                        <a href="editer.php?id=<?= $p['id'] ?>"
                           class="btn btn-warning btn-sm">

                            ✏️

                        </a>

                        <a href="supprimer.php?id=<?= $p['id'] ?>"
                           class="btn btn-danger btn-sm">

                            🗑

                        </a>

                    </td>

                </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>