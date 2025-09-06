<?php 

class DAO{
	function getPDO(){
        return new PDO('mysql:host=127.0.0.1:3307;dbname=gestion_stock','root','');
	}
	function enregistrerClient($n,$a,$t,$e){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("insert into clients (nom,adresse,telephone,email) values (?,?,?,?);");
		$res->execute(array($n,$a,$t,$e));
	}
	function enregistrerClient2($re,$li,$pu,$qte,$pv,$ca){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("insert into produit values (?,?,?,?,?,?);");
		$res->execute(array($re,$li,$pu,$qte,$pv,$ca));
	}
	function enregistrerutilisateur($nom,$login,$password){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("insert into administrateur (login,password,username) values (?,?,?);");
		$res->execute(array($nom,$login,$password));
	}
	function listeClients(){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("SELECT * FROM clients;");
		$res->execute();
		$lst=[];
		while($ligne=$res->fetch()){
			$lst[]=new Client($ligne["id"],$ligne["nom"],$ligne["adresse"],$ligne["telephone"],$ligne["email"]);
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
		$res=$pdo->prepare("SELECT * FROM clients where id=?;");
		$res->execute(array($id));

		if($ligne=$res->fetch()){
			return new Client($ligne["id"],$ligne["nom"],$ligne["adresse"],$ligne["telephone"],$ligne["email"]);
		}
		return null;
	}
	function updateClient($id,$nom,$adresse,$telephone,$email){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("update clients SET nom=?,adresse=?,telephone=?,email=? where id=?; ");
		$res->execute(array($nom,$adresse,$telephone,$email,$id));
	}
	function delete($id){
		$pdo=$this->getPDO();
		$req = $pdo->prepare('delete from clients where id=?');
		$req->execute([$id]);
	}

}



?>