<?php
$id= $_GET['id'];
require '../include/connexion.php';
$req = $db->prepare('delete from categories where id=?');
$req->execute([$id]);
header('location: list.php?msg=deleted');