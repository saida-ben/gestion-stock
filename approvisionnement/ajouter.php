<?php
if(isset($_POST['submit'])){
	require_once("categorie.php");
	extract($_POST);
	$c=new approvisionnement("",$num,$date,$fournisseur,$produit_commandee,$qte);
    $c->save();
    header('location: list.php');
}

?>












<?php include_once('../include/start.php')?>

<!doctype html>
<html lang="en">
<head>
    <title>Accueil</title>
</head>
<body>
<div class="container py-2">
    <?php
    require_once '../include/connexion.php';
    require_once '../categorie/daoc.php';
    $categoryId = $_GET['id'] ?? NULL;
    $categories = $db->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_OBJ);
    if (!is_null($categoryId)) {
        $sqlState = $db->prepare("SELECT * FROM produit WHERE id=? ");
        $sqlState->execute([$categoryId]);
        $produits = $sqlState->fetchAll(PDO::FETCH_OBJ);
    } else {
        $produits = $db->query("SELECT * FROM produit ")->fetchAll(pdo::FETCH_OBJ);
    }

    $activeClasses = 'active bg-success rounded border-success';
    ?>
            <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Liste des catégories</h4>
                            </div>
                            <div class="card-body">
                                <div class="basic-list-group">
                                    <div class="list-group">
 <li class="list-group-item <?= $categoryId == NULL ? $activeClasses : '' ?>">
                        <a class="btn btn-default w-100" href="produit.php">
                            <i class="fa fa-solid fa-border-all"></i> Voir tout les produits
                        </a>
                    </li>
                    <?php
                    foreach ($categories as $categorie) {
                        $active = $categoryId === $categorie->id ? $activeClasses : '';
                        ?>
                        <li class="list-group-item list-group-item-action" <?= $active ?>">
                            <a class="btn btn-default w-100"
                               href="in.php?id=<?php echo $categorie->id ?>">
                                <i class="fa <?php echo $categorie->icone ?>"></i> <?php echo $categorie->nom ?>
                            </a>
                            
                        </li>
                        <?php
                    }
                    ?>
                </ul>
            </div>
           












