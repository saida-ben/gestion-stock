<?php require '../include/connexion.php'; ?>

<?php
require_once("categorie.php");
if(isset($_GET['id'])){
  $client=approvisionnement::get($_GET['id']);
}
?>
<?php require('../include/start.php') ?>
 


<div class="col-xl-12 col-lg-12">
<a href="list.php" class="btn btn-primary mb-2">Retour à la liste</a>
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Modifier la commande</h4>
                            </div>
                            <div class="card-body">
                                <div class="basic-form">

                                    <form method="POST" action="modifierClient.php">
                <input value="<?=$client->id?>" name="id" type="hidden">

                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="num">Num</label>
                                                <input value="<?= $client->num?>" type="text" name="num" class="form-control" >
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="date">Date</label>
                                                <input value="<?= $client->date ?>" type="date" name="date" class="form-control" >
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="fournisseur">fournisseur</label>
                                                <select value="<?= $client->fournisseur ?>"type="text" name="fournisseur" id="client_id" class="form-control">
                                                    <?php $req = $db->query("select * from fournisseurs");
                                                            while($data = $req->fetch()):
                                                    ?>
                                                    <option value="<?= $data['id'] ?>"><?= $data['nom'] ?></option>
                                                    <?php endwhile; ?>
                                                </select>   
                                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="client_id">produit_commandee</label>
                                                <select value="<?= $client->produit_commandee ?>"type="text" name="produit_commandee" id="client_id" class="form-control">
                                                    <?php $req = $db->query("select * from produit");
                                                            while($data = $req->fetch()):
                                                    ?>
                                                    <option value="<?= $data['id'] ?>"><?= $data['libelle'] ?></option>
                                                    <?php endwhile; ?>
                                                </select>   
                                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="qte">qte</label>
                                                <input value="<?= $client->qte ?>" type="texte" name="qte" class="form-control" >
                                            </div>
                                        </div>
                                        </div>
                                        <button type="submit" name="submit" class="btn btn-primary col-md-12">Modifier</button>
                                    </form>
                                </div>
                            </div>
                        </div>
					</div>


<?php require('../include/end.php') ?>