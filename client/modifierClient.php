<?php
	require_once("Client.php");
	extract($_POST);
	$c=new Client($id,$nom,$adresse,$telephone,$email);
	$c->update();
	header("location:list.php")
?>