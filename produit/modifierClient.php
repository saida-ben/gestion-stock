<?php
	require_once("Produit.php");
	extract($_POST);
	$Produit=new Produit($id,$reference,$libelle,$prix_unitaire,$qte_initiale,$prix_achat,$prix_vente,$categorie);
	$Produit->update();
	header("location:list.php")
?>