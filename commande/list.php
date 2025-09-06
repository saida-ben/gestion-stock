<?php require('categorie.php') ?>
<?php require('../include/connexion.php') ?>
<?php require('../include/start.php') ?>


<div class="container">
<div class="row">
<div class="col-12">
<div class="row">
            <div class="col-md-8 mx-auto">
                <?php if(isset($_GET['msg']) && $_GET['msg']=='added'): ?>
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        Ajouter avec succes
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>
                <?php if(isset($_GET['msg']) && $_GET['msg']=='deleted'): ?>
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        Supprimer avec succes
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>
                <?php if(isset($_GET['msg']) && $_GET['msg']=='updated'): ?>
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        modifier avec succes
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>
            </div>
</div>
<a href="add.php" class="btn btn-primary mb-2">+ Ajouter commande</a>
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Liste des commandes</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                <table id="example3" class="display" style="min-width: 845px">
                                        <thead>
                                            <tr>
                                                <th>Num</th>
                                                <th>Date</th>
                                                <th>produit commandee</th>
                                                <th>Client</th>
                                                <th>qte</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>

<?php
                                                $req = $db->query('select * from commande');
                                                while($data = $req->fetch()):
                                                    $client = $data['client_id'];
                                                    $req1 =  $db->query("select * from clients where id= $client");
                                                    $data1 = $req1->fetch();
                                                    $produit = $data['produit_commandee'];
                                                    $req3 =  $db->query("select * from produit where id= $produit");
                                                    $data3 = $req3->fetch();
                                            ?>
                                            <tr>
                                                
                                                <td><?= $data['num'] ?></td>
                                                <td><?= $data['date'] ?></td>
                                                <td><?= $data1['nom'] ?></td>
                                                <td><?= $data3['libelle'] ?></td>
                                                <td><?= $data['qte'] ?></td>
                                                <td>
						<div class="dropdown">
						<button type="button" class="btn btn-success light sharp" data-toggle="dropdown" aria-expanded="false">
							<svg width="20px" height="20px" viewBox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><rect x="0" y="0" width="24" height="24"></rect><circle fill="#000000" cx="5" cy="12" r="2"></circle><circle fill="#000000" cx="12" cy="12" r="2"></circle><circle fill="#000000" cx="19" cy="12" r="2"></circle></g></svg>
						</button>
						<div class="dropdown-menu" x-placement="top-start" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 0px, 0px);">
							<a class="dropdown-item" href="update.php?id=<?=$data['id'] ?>">Edit</a>
                            <?php echo '<a class="dropdown-item" href="delete.php?id='.$data['id'].'" onclick="return confirm(\'Êtes-vous sûr de vouloir supprimer cette ligne ?\');">delete</a>';?>                                    
                            <a class="dropdown-item" href="details.php?id=<?= $data['id'] ?>">facture</a>
       
                        </div>
                      
                       
					</td>																							
                </tr>
                <?php
                                                endwhile;
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                    </div>
<?php require('../include/end.php') ?>