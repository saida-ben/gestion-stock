<?php require '../include/connexion.php'; ?>
<?php 
  

require_once("Produit.php");
if(isset($_GET['id'])){
  $p=Produit::getProduit($_GET['id']);
}
?>
<?php require('../include/start.php') ?>
 


<div class="col-xl-12 col-lg-12">
<a href="list.php" class="btn btn-primary mb-2">Retour à la liste</a>
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Modifier un produit</h4>
                            </div>
                            <div class="card-body">
                                <div class="basic-form">

                                    <form method="POST" enctype="multipart/form-data" action="modifierClient.php">
                                    <input value="<?=$p->id?>" name="id" type="hidden">

                                        <div class="form-row">
                                            <div class="form-group col-md-3">
                                                <label>Reference</label>
                                                <input value="<?=$p->reference?>" type="text" name="reference" class="form-control" >
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label>Libelle</label>
                                                <input value="<?= $p->libelle ?>" type="text" name="libelle" class="form-control" >
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label>Prix unitaire</label>
                                                <input value="<?= $p->prix_unitaire ?>" type="number" name="prix_unitaire" class="form-control" >
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label>Qte stock</label>
                                                <input value="<?= $p->quanite ?>" type="number" name="qte_initiale" class="form-control">
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label>Prix achat</label>
                                                <input value="<?= $p->prix_achat ?>" type="number" name="prix_achat" class="form-control">
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label>Prix vente</label>
                                                <input value="<?= $p->prix_vente ?>" type="number" name="prix_vente" class="form-control" >
                                            </div>
                                            
                                        
                                            <div class="form-group col-md-3">
                                                <label>Categorie</label>
                                               
                                            <select value="<?= $p->categorie ?>"  type="text" name="categorie" id="categorie" class="form-control">
                                                    <?php $req = $db->query("select * from categories");
                                                            while($data = $req->fetch()):
                                                    ?>
                                                    <option value="<?= $data['id'] ?>"><?= $data['nom'] ?></option>
                                                    <?php endwhile; ?>
                                                </select>
                                        </div>
                                        </div>
                                        <button type="submit" name="submit" class="btn btn-primary col-md-12">Modifier</button>
                                    </form>
                                </div>
                            </div>
                        </div>
					</div>


<?php require('../include/end.php') ?>