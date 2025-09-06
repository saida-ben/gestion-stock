<?php
$id= $_GET['id'];
require '../include/connexion.php';
$req = $db->prepare('delete from caissa where id=?');
$req->execute([$id]);
header('location:tiquet.php?msg=deleted');