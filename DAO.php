<?php 
class DAO{
	function getPDO(){
        return new PDO('mysql:host=127.0.0.1:3307;dbname=gestion_stock','root','');
	}
	function enregistrerClient($n,$a,$t,$e){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("insert into client (nom,adresse,tel,email) values (?,?,?,?);");
		$res->execute(array($n,$a,$t,$e));
	}
	function listeClients(){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("SELECT * FROM client;");
		$res->execute();
		$lst=[];
		while($ligne=$res->fetch()){
			$lst[]=new Client($ligne["idClient"],$ligne["nom"],$ligne["adresse"],$ligne["tel"],$ligne["email"]);
		}
		return $lst;
	}
	function authentification($login,$password){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("SELECT * FROM administrateur where login=? and password =? ;");
		$res->execute(array($login,$password));
		if($res->fetch()) return True;
		return False;
	}
	function getClient($id){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("SELECT * FROM client where idClient=?;");
		$res->execute(array($id));

		if($ligne=$res->fetch()){
			return new Client($ligne["idClient"],$ligne["nom"],$ligne["adresse"],$ligne["tel"],$ligne["email"]);
		}
		return null;
	}
	function updateClient($id,$nom,$adresse,$telephone,$email){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("update client SET nom=?,adresse=?,tel=?,email=? where idClient=?; ");
		$res->execute(array($nom,$adresse,$telephone,$email,$id));
	}


}



?>