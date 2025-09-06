<?php 

class DAOC{
	function getPDO(){
		return new PDO('mysql:host=127.0.0.1:3307;dbname=gestion_stock','root','');
	}
	function enregistrerCategorie($id,$n,$d,$c,$pc,$q){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("insert into commande values (?,?,?,?,?,?);");
		$res->execute(array($id,$n,$d,$c,$pc,$q));
	}
	
	function enregistrerutilisateur($nom,$login,$password){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("insert into administrateur (login,password,username) values (?,?,?);");
		$res->execute(array($nom,$login,$password));
	}
	function listeCommande(){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("SELECT * FROM commande;");
		$res->execute();
		$lst=[];
		while($ligne=$res->fetch()){
			$lst[]=new categorie($ligne["id"],$ligne["num"],$ligne["date"],$ligne["produit_commandee"],$ligne["client_id"],$ligne["qte"]);
		}
		return $lst;
	}
	

	function getCommande($id){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("SELECT * FROM commande where id=?;");
		$res->execute(array($id));
		if($ligne=$res->fetch()){
			return new categorie($ligne["id"],$ligne["num"],$ligne["date"],$ligne["produit_commandee"],
			$ligne["client_id"],$ligne["qte"]);
		}
		return null;
	}




	function updateCommande($id,$num,$date,$fournisseur,$produit_commandee,$qte){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("update commande SET num=?,date=?,produit_commandee=?,client_id=?,qte=? where id=?; ");
		$res->execute(array($num,$date,$produit_commandee,$client,$qte,$id));
	}

}



?>