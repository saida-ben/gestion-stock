<?php 
  

require_once("Client.php");
if(isset($_GET['id'])){
  $client=Client::getClient($_GET['id']);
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
                                    <div class="form-row">
                <input value="<?=$client->id?>" name="id" type="hidden">
                                            <div class="form-group col-md-6">
                    <label for="nom">Nom</label>
                    <input value="<?=$client->nom?>" name="nom" type="text" class="form-control" >
                  </div>
                  <div class="form-group col-md-3">
                    <label for="adresse">Adresse</label>
                    <input value="<?=$client->adresse?>"  name="adresse"  type="text" class="form-control"  >
                  </div>
                  <div class="form-group col-md-6">
                    <label for="email">Email</label>
                    <input  value="<?=$client->email?>" name="email"  type="text" class="form-control"  >
                  </div>
                  <div class="form-group col-md-3">
                    <label for="telephone">Telephone</label>
                    <input  value="<?=$client->telephone?>" name="telephone"  type="text" class="form-control"  >
                  </div>
                </div>
                <!-- /.card-body -->
                <button type="submit" name="submit" class="btn btn-primary col-md-12">Modifier</button>
                                    </form>
                                </div>
                            </div>
                        </div>
					</div>


<?php require('../include/end.php') ?>