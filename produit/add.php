
<?php require('../include/start.php') ?>
<?php require('../include/connexion.php') ?>



<div class="col-xl-12 col-lg-12">
<a href="list.php" class="btn btn-primary mb-2">Retour à la liste</a>
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Ajouter un produit</h4>
                            </div>
                            <div class="card-body">
                                <div class="basic-form">
                                    <form method="POST" enctype="multipart/form-data" action="ajouterProduit.php">
                                  <div class="form-row">
                                  

                                            <div class="form-group col-md-3">
                                                <label>Reference</label>
                                                <input type="text" name="reference" class="form-control" >
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label>Libelle</label>
                                                <input type="text" name="libelle" class="form-control" >
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label>Prix unitaire</label>
                                                <input type="number" name="prix_unitaire" class="form-control" >
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label>quantite</label>
                                                <input type="number" name="qte_initiale" class="form-control" >
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label>Prix achat</label>
                                                <input type="number" name="prix_achat" class="form-control">
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label>Prix vente</label>
                                                <input type="number" name="prix_vente" class="form-control" >
                                            </div>
                                           
                                            <div class="form-group col-md-6">
                                                <?php
        $categories = $db->query('SELECT*  FROM categories')->fetchAll(PDO::FETCH_ASSOC);
        ?>
        <label class="form-label">Catégorie</label>
        <select name="categorie" class="form-control">
            <option value="">Choisissez une catégorie</option>
            <?php
            foreach ($categories as $categorie) {
                echo "<option value='" . $categorie['id'] . "'>" . $categorie['nom'] . "</option>";
            }
            ?>
        </select>
                                            </div>
                                            </div>
                                        </div>
                                        </div>
                                        <button type="submit" name="submit" class="btn btn-primary col-md-12">Ajouter</button>
                                    </form>
                                </div>
	              </form>
                  </thead> 
                </table>
              </div>
<?php require('../include/end.php') ?>