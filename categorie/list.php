<?php require 'cat.php' ?>
<?php require('../include/start.php') ?>

<div class="container">
<div class="row">
<div class="col-12">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <?php if(isset($_GET['msg']) && $_GET['msg']=='add'): ?>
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
<a href="../categorie/add.php"  class="btn btn-primary mb-2">+ Ajouter Categorie</a>
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Liste des Categories</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                
                                <table id="example3" class="display" style="min-width: 845px">
							
                                        <thead>
                                            <tr>

                                                <th>Nom</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php 
$lst=cat::listedecat();
foreach ($lst as $cat) {
?>  
                  <tr>
                    <td><?=$cat->nom?></td>
                    
                    <td>
                                         
                                                <div class="dropdown">
														<button type="button" class="btn btn-success light sharp" data-toggle="dropdown" aria-expanded="false">
															<svg width="20px" height="20px" viewBox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><rect x="0" y="0" width="24" height="24"></rect><circle fill="#000000" cx="5" cy="12" r="2"></circle><circle fill="#000000" cx="12" cy="12" r="2"></circle><circle fill="#000000" cx="19" cy="12" r="2"></circle></g></svg>
														</button>
														<div class="dropdown-menu" x-placement="top-start" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 0px, 0px);">
															<a class="dropdown-item" href="update.php?id=<?= $cat->id ?>">Edit</a>
                                                            <?php echo '<a class="dropdown-item" href="delete.php?id='.$cat->id.'" onclick="return confirm(\'Êtes-vous sûr de vouloir supprimer cette ligne ?\');">Supprimer</a>';?>                                                        </div>
														</div>
													</div>
																									
												</td>												
                                            </tr>
                                        <?php
                                            };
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