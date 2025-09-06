<?php
	require_once("fournisseur.php");
	extract($_POST);
	$c=new fournisseur($id,$nom,$adresse,$telephone,$email);
	$c->update();
	header("location:list.php")
?>