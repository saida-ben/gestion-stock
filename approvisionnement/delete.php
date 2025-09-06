<?php
$id= $_GET['id'];
require '../include/connexion.php';
$req = $db->prepare('delete from approvisionnement where id=?');
$req->execute([$id]);
header('location:list.php?msg=deleted');