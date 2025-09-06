<?php 

class DAO{
	function getPDO(){
        return new PDO('mysql:host=127.0.0.1:3307;dbname=gestion_stock','root','');
	}
	function enregistrerfournisseur($n,$a,$t,$e){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("insert into fournisseurs (nom,adresse,telephone,email) values (?,?,?,?);");
		$res->execute(array($n,$a,$t,$e));
	}

	function listefourn(){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("SELECT * FROM fournisseurs;");
		$res->execute();
		$lst=[];
		while($ligne=$res->fetch()){
			$lst[]=new fournisseur($ligne["id"],$ligne["nom"],$ligne["adresse"],$ligne["telephone"],$ligne["email"]);
		}
		return $lst;
	}
	
	function getfourn($id){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("SELECT * FROM fournisseurs where id=?;");
		$res->execute(array($id));

		if($ligne=$res->fetch()){
			return new fournisseur($ligne["id"],$ligne["nom"],$ligne["adresse"],$ligne["telephone"],$ligne["email"]);
		}
		return null;
	}
	function updateClient($id,$nom,$adresse,$telephone,$email){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("update fournisseurs SET nom=?,adresse=?,telephone=?,email=? where id=?;");
		$res->execute(array($nom,$adresse,$telephone,$email,$id));
	}


}



?>