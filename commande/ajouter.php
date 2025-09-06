<?php
if(isset($_POST['submit'])){
	require_once("categorie.php");
	extract($_POST);
	$c=new categorie("",$num,$date,$client,$produit_commandee,$qte);
    $c->save();
    header('location: list.php');
}

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="keywords" content="" />
	<meta name="author" content="" />
	<meta name="robots" content="" />
    <meta name="viewport" content="width=device-width,initial-scale=1">
	<meta name="description" content="Zenix - Crypto Admin Dashboard" />
	<meta property="og:title" content="Zenix - Crypto Admin Dashboard" />
	<meta property="og:description" content="Zenix - Crypto Admin Dashboard" />
	<meta property="og:image" content="https://zenix.dexignzone.com/xhtml/social-image.png" />
	<meta name="format-detection" content="telephone=no">
    <title>Zenix -  Crypto Admin Dashboard </title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="./images/favicon.png">
    <!-- Custom Stylesheet -->
	<link href="../vendor/bootstrap-select/dist/css/bootstrap-select.min.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">

</head>

<div class="card">
  <div class="card-header bg-black"></div>
  <div class="card-body">

    <div class="container">
      <div class="row">
        <div class="col-xl-12">
          <i class="far fa-building text-danger fa-6x float-start"></i>
        </div>
      </div>


      <div class="row">
        <div class="col-xl-12">

          <ul class="list-unstyled float-end">
            <li style="font-size: 30px; color: red;">Company</li>
            <li>123, Elm Street</li>
            <li>123-456-789</li>
            <li>mail@mail.com</li>
          </ul>
        </div>
      </div>

      <div class="row text-center">
        <h3 class="text-uppercase text-center mt-3" style="font-size: 40px;">Invoice</h3>
        <p>123456789</p>
      </div>

      <div class="row mx-3">
        <table class="table">
          <thead>
            <tr>
              <th scope="col">Description</th>
              <th scope="col">Amount</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Samsung TV</td>
              <td><i class="fas fa-dollar-sign"></i> 500,00</td>
            </tr>
            <tr>
              <td>JBL Speaker</td>
              <td><i class="fas fa-dollar-sign"></i> 300,00</td>
            </tr>
            <tr>
              <td>Macbook Air</td>
              <td><i class="fas fa-dollar-sign"></i> 1000,00</td>
            </tr>
            <tr>
              <td>Iphone 11 PRO</td>
              <td><i class="fas fa-dollar-sign"></i> 5000,00</td>
            </tr>
          </tbody>
        </table>

      </div>
      <div class="row">
        <div class="col-xl-8">
          <ul class="list-unstyled float-end me-0">
            <li><span class="me-3 float-start">Total Amount:</span><i class="fas fa-dollar-sign"></i> 6850,00
            </li>
            <li> <span class="me-5">Discount:</span><i class="fas fa-dollar-sign"></i> 500,00</li>
            <li><span class="float-start" style="margin-right: 35px;">Shippment: </span><i
                class="fas fa-dollar-sign"></i> 500,00</li>
          </ul>
        </div>
      </div>
      <hr>
      <div class="row">
        <div class="col-xl-8" style="margin-left:60px">
          <p class="float-end"
            style="font-size: 30px; color: red; font-weight: 400;font-family: Arial, Helvetica, sans-serif;">
            Total:
            <span><i class="fas fa-dollar-sign"></i> 6350,00</span></p>
        </div>

      </div>

      <div class="row mt-2 mb-5">
        <p class="fw-bold">Date: <span class="text-muted">23 June 20221</span></p>
        <p class="fw-bold mt-3">Signature:</p>
      </div>

    </div>



  </div>
  <div class="card-footer bg-black"></div>
</div>       
<?php require '../include/connexion.php'; ?>
<?php
$id= $_GET['id'];
$req = $db->prepare('select * from commande where id=:id');
$req->execute(['id' => $id]);
$data = $req->fetch();
$num = $data['num'];
$client = $data['client_id'];
$req3 = $db->prepare('select * from clients where id=:id');
$req3->execute(['id' => $client]);
$data3 = $req3->fetch();
$client = $data3['nom'];
?>
<script
			src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"
			integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg=="
			crossorigin="anonymous"
			referrerpolicy="no-referrer"
		></script>

<a href="list.php"  class="btn btn-success mb-2">Retour à la liste</a>
        
<div class="card">
		<div id="invoice">
              <div class="card-body">
                <div class="d-flex align-items-center">
                   <h5 class="mb-0">Details de la commande <?= $num ?></h5>
                    <form class="ms-auto position-relative">
                      <div class="position-absolute top-50 translate-middle-y search-icon px-3"><ion-icon name="search-sharp"></ion-icon></div>
                    </form>
                </div>
                <div class="table-responsive mt-3">
                  <table class="table align-middle">
                    <thead class="table-secondary">
                      <tr>
                                            <th>produit</th>
                                            <th>qte</th>
                                            <th>prix unitaire</th>
                                            <th>total</th>
                      </tr>
                    </thead>
                    <tbody>
                    <?php
                            $total = 0;
                            $req =  $db->query("select * from commande where id= $id");
                            while($data = $req->fetch()):
                            $prod = $data['produit_commandee'];
                            $req1 =  $db->query("select * from produit where id= $prod");
                            $data1 = $req1->fetch();

                                        ?>
                            <tr>
                            <td><?= $data1['libelle'] ?></td>
                            <td><?= $data['qte'] ?></td>
                            <td><?= $data1['prix_unitaire'] ?></td>
                             <?php 
                              $qte = (int) $data['qte'];
                              $prix = (int) $data1['prix_unitaire'];
                              $calcul = $qte * $prix ;
                              $total+=$calcul;
                              ?>
                            <td><?= $calcul ?></td>													
                        </tr>
                            <?php
                                endwhile;
                            ?>    
                  </tbody>
                  </table>
                  <h5 class="card-title">Sous total :<?= $total ?></h5>
                </div>
            </div>
        </div>
        </div>
        

                  <button class="btn btn-primary col-md-12" id="download-button">Download as PDF</button>

		<script>
			const button = document.getElementById('download-button');
			function generatePDF() {
				// Choose the element that your content will be rendered to.
				const element = document.getElementById('invoice');
				// Choose the element and save the PDF for your user.
				html2pdf().from(element).save();
			}
			button.addEventListener('click', generatePDF);
		</script>
 <script src="../vendor/global/global.min.js"></script>
	<script src="../vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
    <script src="../js/custom.min.js"></script>
	<script src="../js/deznav-init.js"></script>
    
    
</body>
</html>