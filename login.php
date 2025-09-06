<?php 
require_once("Administrateur.php");
	extract($_POST);
	$a=new Administrateur("",$login,$password);
	if($a->estUnAdmin()){
		session_start();
		$_SESSION['login']=$login;
		header("location:index/index.php");
	}else{
		header("location:admin.php");

	}


?>