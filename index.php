

<?php require('include/head.php') ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
									</div>
                                    <h4 class="text-center mb-4">Connectez-vous</h4>
                                    <form action="login.php" method="POST">                                        <div class="form-group">
                                            <label class="mb-1" for="user"><strong>Admin</strong></label>
                                            <input type="text" class="form-control" name="login" required="">
                                           
                                        </div>
                                        <div class="form-group">
                                            <label for="pass" class="mb-1"><strong>Password</strong></label>
                                            <input type="password" class="form-control" name="password" >
                                
                                        </div>
                                           
                                
                                    
                                        <div class="text-center">
                                         
                                        <button type="submit" name="submit" class="btn btn-primary btn-block">connecter_vous</button>
                                        </div>
                                    </form>
                                    <div class="new-account mt-3">
                                        <p>vous n'avez pas de compte <a class="text-primary" href="register.php">S'inscrire</a></p>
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
</html>
        </div>
    </div>

    <?php require('include/bottom.php') ?>