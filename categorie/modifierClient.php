<?php
	require_once("cat.php");
	extract($_POST);
	$c=new cat($id,$nom);
	$c->update();
	header("location:list.php")
?>