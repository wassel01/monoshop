<?php
session_start();
require_once "../config/commandes.php";

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

if(isset($_POST['ajouter'])){

    $nom = htmlspecialchars($_POST['nom']);
    $prix = htmlspecialchars($_POST['prix']);
    $description = htmlspecialchars($_POST['description']);

    $imageName = $_FILES['image']['name'];
    $tmpName = $_FILES['image']['tmp_name'];

    $uniqueName = time()."_".$imageName;

    $folder = "../uploads/";

    if(!is_dir($folder)){
        mkdir($folder,0777,true);
    }

    move_uploaded_file($tmpName,$folder.$uniqueName);

    $image = "uploads/".$uniqueName;

    ajouter($nom,$image,$prix,$description);

    header("Location: afficher.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>

<meta charset="UTF-8">
<title>Ajouter Produit</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/admin.css">

</head>

<body>

<?php include("includes/sidebar.php"); ?>
<?php include("includes/header.php"); ?>

<div class="main-content">

    <div class="admin-card">

        <h2 class="mb-4 fw-bold">
            ➕ Ajouter Produit
        </h2>

        <form method="POST" enctype="multipart/form-data">

            <input type="text"
                   name="nom"
                   class="form-control mb-3"
                   placeholder="Nom produit"
                   required>

            <input type="file"
                   name="image"
                   class="form-control mb-3"
                   required>

            <input type="number"
                   name="prix"
                   class="form-control mb-3"
                   placeholder="Prix"
                   required>

            <textarea name="description"
                      class="form-control mb-4"
                      placeholder="Description"></textarea>

            <button class="btn btn-custom w-100"
                    name="ajouter">

                Ajouter Produit

            </button>

        </form>

    </div>

</div>

</body>
</html>