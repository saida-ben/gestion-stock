<?php
if(isset($_POST['submit'])){
	require_once("Client.php");
	extract($_POST);
	$c=new Client("",$nom,$adresse,$telephone,$email);
    $c->save();
    header('location: list.php');
}

?>