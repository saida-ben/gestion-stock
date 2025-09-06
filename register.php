<?php require 'include/sess.php'; ?>
<?php require 'include/connexion.php'; 


if(isset($_POST['submit'])){
    $user = $_POST['user'];
    $pass = md5($_POST['pass']);
    
    $req = $db->prepare("insert into users(user,pass) values(?,?)");
    $req->execute([$user,$pass]);
    header('location: index.php');
}
?>
<?php require('include/head.php') ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<body class="vh-100">
    <div class="authincation h-100">
        <div class="container h-100">
            <div class="row justify-content-center h-100 align-items-center">
                <div class="col-md-6">
                    <div class="authincation-content">
                        <div class="row no-gutters">

                            <div class="col-xl-12">
                                <div class="auth-form">
									<div class="text-center mb-3">
                                    <img  width="80" height="60" src="images/logos/marjane.jpg" alt="">
									</div>
                                    <h4 class="text-center mb-4">S'incrire </h4>
                                    <form action="" method="POST">
                                    <div class="login-box">

                                        <div class="form-group">
                                            <label class="mb-1" for="user"><strong>Email</strong></label>
                                            <input type="text" class="form-control" name="user"required=""> 
                            
                                        </div>
                                        <div class="form-group">
                                            <label class="mb-1" for="pass"><strong>Password</strong></label>
                                            <input type="password" name="pass"class="form-control" required="">
                                        </div>
                                      
                                        <div class="text-center">
                                            <button type="submit" class="btn btn-primary btn-block" name="submit">inscrivez-vous</button>
                                        </div>
                                    </form>
                                    <div class="new-account mt-3">
                                        <p>vous avez déjà un compte?  <a class="text-primary" href="index.php">connectez-vous</a></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!--**********************************
        Scripts
    ***********************************-->
    <!-- Required vendors -->
    <script src="./vendor/global/global.min.js"></script>
	<script src="./vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
    <script src="./js/custom.min.js"></script>
	<script src="./js/deznav-init.js"></script>
    
    
</body>
</html>

<?php require('include/bottom.php') ?>