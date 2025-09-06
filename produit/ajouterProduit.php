<?php
	require_once("Produit.php");
	extract($_POST);
	$Produit=new Produit("",$reference,$libelle,$prix_unitaire,$qte_initiale,$prix_achat,$prix_vente,$categorie);
	$Produit->save();
	header("location:list.php");
?>
