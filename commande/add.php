<?php require '../include/connexion.php'; ?>

<?php
if(isset($_POST['submit'])){
    $num = $_POST['num'];
    $date = $_POST['date'];
    $qte = $_POST['qte'];
    $client_id = $_POST['client_id'];
    $produit_commandee = $_POST['produit_commandee'];
    $req = $db->prepare("insert into commande(num,date,produit_commandee,client_id,qte) values(?,?,?,?,?)");
    $req->execute([$num,$date,$produit_commandee,$client_id,$qte]);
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
                                                <label for="produit_commandee">produit_commandee</label>
                                                <select type="text" name="produit_commandee" id="produit_commandee" class="form-control">
                                                    <?php $req = $db->query("select * from produit");
                                                            while($data = $req->fetch()):
                                                    ?>
                                                    <option value="<?= $data['id'] ?>"><?= $data['libelle'] ?></option>
                                                    <?php endwhile; ?>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="client_id">Client</label>
                                                <select type="text" name="client_id" id="client_id" class="form-control">
                                                    <?php $req = $db->query("select * from clients");
                                                            while($data = $req->fetch()):
                                                    ?>
                                                    <option value="<?= $data['id'] ?>"><?= $data['nom'] ?></option>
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