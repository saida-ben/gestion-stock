<?php
if(isset($_POST['submit'])){
	require_once("cat.php");
	extract($_POST);
	$c=new cat("",$nom);
    $c->save();
    header('location: list.php');
}

?>