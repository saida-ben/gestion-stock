<?php require '../include/connexion.php'; ?>

<?php
if(isset($_POST['submit'])){
    $num = $_POST['num'];
    $date = $_POST['date'];
    $fournisseur = $_POST['fournisseur'];
    $produit_commandee = $_POST['produit_commandee'];
    $qte = $_POST['qte'];
    $req = $db->prepare("insert into approvisionnement(num,date,fournisseur,produit_commandee,qte) values(?,?,?,?,?)");
    $req->execute([$num,$date,$fournisseur,$produit_commandee,$qte]);
    header('location:list.php?msg=added');
}

?>
<?php require('../include/start.php') ?>
 


<div class="col-xl-12 col-lg-12">
<a href="list.php" class="btn btn-primary mb-2">Retour à la liste</a>
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Ajouter une commande</h4>
                            </div>
                            <div class="card-body">
                                <div class="basic-form">
                                    <form method="POST">

                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="num">Num</label>
                                                <input type="text" name="num" class="form-control" >
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="date">Date</label>
                                                <input type="date" name="date" class="form-control" >
                                            </div>
                                        
                                            <div class="form-group col-md-6">
                                                <label for="fournisseur">fournisseur</label>
                                                <select type="text" name="fournisseur" id="fournisseur" class="form-control">
                                                    <?php $req=$db->query("select * from fournisseurs");
                                                            while($b=$req->fetch()):
                                                    ?>
                                                    <option value="<?=$b['nom'] ?>"><?=$b['nom'] ?></option>
                                                    <?php endwhile; ?>
                                                </select>
                                            </div> <div class="form-group col-md-6">
                                                <label for="produit_commandee">produit_commandee</label>
                                                <select type="text" name="produit_commandee" id="produit_commandee" class="form-control">
                                                    <?php $req = $db->query("select * from produit");
                                                            while($data = $req->fetch()):
                                                    ?>
                                                    <option value="<?= $data['libelle'] ?>"><?= $data['libelle'] ?></option>
                                                    <?php endwhile; ?>
                                                </select>
                                            </div>
                                          
                                           
                                            <div class="form-group col-md-6">
                                                <label for="qte">qte</label>
                                                <input type="text" name="qte" class="form-control" >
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