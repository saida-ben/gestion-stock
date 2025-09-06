<?php
	require_once("categorie.php");
	extract($_POST);
	$c=new approvisionnement($id,$num,$date,$fournisseur,$produit_commandee,$qte);
	$c->update();
	header("location:list.php")
?>