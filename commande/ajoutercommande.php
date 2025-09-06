<?php     require_once("../man.php"); ?>
            <!-- Navbar End -->


            <!-- Form Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="row g-4">
                    <div class="col-sm-12 col-xl-12">
                        <div class="bg-secondary rounded h-100 p-4">
                            <h6 class="mb-4">Ajouter Commande</h6>
                            <form method="post" action="savecommande.php">
                               
                                <div class="mb-3">
                                    <label for="exampleInputPassword1" class="form-label" >Date de commande</label>
                                    <input type="text" class="form-control" id="exampleInputPassword1" name="date_com">
                                </div>
                                <div class="mb-3">
                                    <label for="exampleInputPassword1" class="form-label" >quantite</label>
                                    <input type="text" class="form-control" id="exampleInputPassword1" name="quantite">
                                </div>
                                <div class="mb-3">
                                    <label for="exampleInputPassword1" class="form-label" >id_client</label>
                                    <input type="text" class="form-control" id="exampleInputPassword1" name="idclient">
                                </div>
                                 <div class="mb-3">
                                    <label for="exampleInputPassword1" class="form-label" >id_produit</label>
                                    <input type="text" class="form-control" id="exampleInputPassword1" name="idprd">
                                </div>
                              
                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                            </form>
                        </div>
                    </div>
                    
                    
                    
                   
           

        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/chart/chart.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>