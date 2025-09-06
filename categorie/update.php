<?php require_once("cat.php");
if(isset($_GET['id'])){
  $cat=cat::getCat($_GET['id']);
}
?>

<?php require('../include/start.php') ?>


                <div class="col-xl-12 col-lg-12">
                    <a href="../categorie/list.php" class="btn btn-primary mb-2">Retour à la liste</a>
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Modifier une categorie</h4>
                            </div>
                            <div class="card-body">
                                <div class="basic-form">
                                    <form method="POST" action="modifierClient.php">
                                    <input value="<?=$cat->id?>" name="id" type="hidden">
                                        <div class="form-row">
                                            <div class="form-group col-md-12">
                                                <label for="nom">Nom</label>
                                                <input value="<?= $cat->nom ?>" type="text" name="nom" placeholder="" class="form-control" id="nom" aria-describedby="helpId">
                                            </div>
                                        </div>
                                        
                                        <button type="submit" name="submit" class="btn btn-primary col-md-12">Modifier</button>
                                    </form>
                                </div>
                            </div>
                        </div>
					</div>
                </div>

<?php require('../include/end.php') ?>