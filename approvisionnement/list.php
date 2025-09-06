<?php require('categorie.php') ?>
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
                                                <th>fournisseur</th>
                                                <th>produit commandee</th>
                                                <th>qte</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php 
$lst=approvisionnement::listeDesapp();
foreach ($lst as $categorie) {
?>  
                <tr>
                    <td><?=$categorie->num?></td>
                    <td><?=$categorie->date?></td>
                    <td><?=$categorie->fournisseur?></td>
                    <td><?=$categorie->produit_commandee?></td>
                    <td><?=$categorie->qte?></td>          
                    <td>
						<div class="dropdown">
						<button type="button" class="btn btn-success light sharp" data-toggle="dropdown" aria-expanded="false">
							<svg width="20px" height="20px" viewBox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><rect x="0" y="0" width="24" height="24"></rect><circle fill="#000000" cx="5" cy="12" r="2"></circle><circle fill="#000000" cx="12" cy="12" r="2"></circle><circle fill="#000000" cx="19" cy="12" r="2"></circle></g></svg>
						</button>
						<div class="dropdown-menu" x-placement="top-start" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 0px, 0px);">
							<a class="dropdown-item" href="update.php?id=<?= $categorie->id ?>">Edit</a>
                            <?php echo '<a class="dropdown-item" href="delete.php?id='.$categorie->id.'" onclick="return confirm(\'Êtes-vous sûr de vouloir supprimer cette ligne ?\');">delete</a>';?>                                                        
						</div>
					</td>																							
                </tr>
                                            <?php
}                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                    </div>
<?php require('../include/end.php') ?>