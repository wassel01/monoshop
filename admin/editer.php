<?php
session_start();
require_once "../config/commandes.php";

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];

$req = $pdo->prepare("SELECT * FROM produits WHERE id=?");
$req->execute([$id]);

$produit = $req->fetch();

if(isset($_POST['modifier'])){

    $nom = htmlspecialchars($_POST['nom']);
    $prix = htmlspecialchars($_POST['prix']);
    $description = htmlspecialchars($_POST['description']);

    if(!empty($_FILES['image']['name'])){

        $imageName = $_FILES['image']['name'];
        $tmpName = $_FILES['image']['tmp_name'];

        $uniqueName = time()."_".$imageName;

        move_uploaded_file($tmpName,"../uploads/".$uniqueName);

        $image = "uploads/".$uniqueName;

    }else{

        $image = $produit['image'];
    }

    $req = $pdo->prepare("UPDATE produits SET nom=?,image=?,prix=?,description=? WHERE id=?");

    $req->execute([$nom,$image,$prix,$description,$id]);

    header("Location: afficher.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>

<meta charset="UTF-8">
<title>Modifier Produit</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/admin.css">

</head>

<body>

<?php include("includes/sidebar.php"); ?>
<?php include("includes/header.php"); ?>

<div class="main-content">

    <div class="admin-card">

        <h2 class="fw-bold mb-4">
            ✏️ Modifier Produit
        </h2>

        <form method="POST"
              enctype="multipart/form-data">

            <input type="text"
                   name="nom"
                   value="<?= $produit['nom'] ?>"
                   class="form-control mb-3"
                   required>

            <div class="text-center">

                <img src="../<?= $produit['image'] ?>"
                     class="preview">

            </div>

            <input type="file"
                   name="image"
                   class="form-control mb-3">

            <input type="number"
                   name="prix"
                   value="<?= $produit['prix'] ?>"
                   class="form-control mb-3"
                   required>

            <textarea name="description"
                      class="form-control mb-4"><?= $produit['description'] ?></textarea>

            <button class="btn btn-custom w-100"
                    name="modifier">

                Modifier Produit

            </button>

        </form>

    </div>

</div>

</body>
</html>