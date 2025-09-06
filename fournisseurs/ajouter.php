<?php
if(isset($_POST['submit'])){
	require_once("fournisseur.php");
	extract($_POST);
	$c=new fournisseur("",$nom,$adresse,$telephone,$email);
    $c->save();
    header('location: list.php');
}

?>