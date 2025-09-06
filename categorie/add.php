<?php require 'ajouter.php'; ?>


<?php require('../include/start.php') ?>


                <div class="col-xl-12 col-lg-12">
                    <a href="../categorie/list.php" class="btn btn-primary mb-2">Retour à la liste</a>
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Ajouter une département</h4>
                            </div>
                            <div class="card-body">
                                <div class="basic-form">
                                    <form method="POST">

                                        <div class="form-row">
                                            <div class="form-group col-md-12">
                                                <label for="nom">Nom</label>
                                                <input type="text" name="nom" class="form-control" >
                                            </div>
                                        </div>
                                        
                                        <button type="submit" name="submit" class="btn btn-primary col-md-12">Ajouter</button>
                                    </form>
                                </div>
                            </div>
                        </div>
					</div>
                </div>

<?php require('../include/end.php') ?>