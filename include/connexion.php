<?php
    try{
        $db = new PDO('mysql:host=127.0.0.1:3307;dbname=gestion_stock','root','');
    }catch(PDOException $e){
        die('message '. $e->getMessage()); 
    }