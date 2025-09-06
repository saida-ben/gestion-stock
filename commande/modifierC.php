

<?php
	require_once("categorie.php");
	extract($_POST);
	$c=new categorie($id,$num,$date,$produit_commandee,$client,$qte);
	$c->update();
	header("location:list.php")
?>