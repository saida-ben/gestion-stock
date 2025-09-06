

<?php require('../include/start.php') ?>
 
<?php require('fournisseur.php') ?>


<div class="col-xl-12 col-lg-12">
<a href="list.php" class="btn btn-primary mb-2">Retour à la liste</a>
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Ajouter un fournisseur</h4>
                            </div>
                            <div class="card-body">
                                <div class="basic-form">
                                    <form method="POST" action="ajouter.php">

                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="nom">Nom</label>
                                                <input type="text" name="nom" class="form-control" >
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="adresse">Adresse</label>
                                                <input type="text" name="adresse" class="form-control" >
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="email">Email</label>
                                                <input type="email" name="email" class="form-control" >
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="telephone">Telephone</label>
                                                <input type="tel" name="telephone" class="form-control">
                                            </div>
                                        </div>
                                        </div>
                                        <button type="submit" name="submit" class="btn btn-primary col-md-12">Ajouter</button>
                                    </form>
                                </div>
                            </div>
                        </div>
					</div>


<?php require('../include/end.php') ?>