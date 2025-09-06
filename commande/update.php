<?php require '../include/connexion.php'; ?>

<?php
$id= $_GET['id'];
$req = $db->prepare('select * from commande where id=:id');
$req->execute(['id' => $id]);
$data = $req->fetch();

if(isset($_POST['submit'])){
    $num = $_POST['num'];
    $date = $_POST['date'];
    $qte = $_POST['qte'];
    $client_id = $_POST['client_id'];
    $client_id = $_POST['produit_commandee'];
    $req = $db->prepare("UPDATE commandes SET num=?, date=?, client_id=?,produit_id=?,qte=?  WHERE  id=?");
    $req->execute([$num, $date, $client_id,$produit_commandee,$qte,$id]);
    header('location:list.php?msg=updated');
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
                                    <form method="POST">

                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="num">Num</label>
                                                <input value="<?= $data['num'] ?>" type="text" name="num" class="form-control" >
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="date">Date</label>
                                                <input value="<?= $data['date'] ?>" type="date" name="date" class="form-control" >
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
                                                <label for="qte">qte</label>
                                                <input value="<?= $data['qte'] ?>" type="text" name="qte" class="form-control" >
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