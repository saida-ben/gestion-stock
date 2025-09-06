<?php 

class DAOC{
	function getPDO(){
        return new PDO('mysql:host=127.0.0.1:3307;dbname=gestion_stock','root','');
	}
	function enregistrerCategorie($id,$n,$c,$q){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("insert into caisse values (?,?,?,?);");
		$res->execute(array($id,$n,$c,$q));
	}

	function listeCaisse(){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("SELECT * FROM caisse;");
		$res->execute();
		$lst=[];
		while($ligne=$res->fetch()){
			$lst[]=new caisse($ligne["id"],$ligne["produit"],$ligne["prix"],$ligne["qte"]);
		}
		return $lst;
	}
	
	function getCaisse($id){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("SELECT * FROM caisse where id=?;");
		$res->execute(array($id));

		if($ligne=$res->fetch()){
			return new caisse($ligne["id"],$ligne["produit"],$ligne["prix"],$ligne["qte"]);
		}
		return null;
	}
	function updateCommande($id,$num,$date,$client,$produit_commandee,$qte){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("update commandes SET num=?,date=?,client=?,produit_commandee=?,qte=? where id=?; ");
		$res->execute(array($num,$date,$client,$produit_commandee,$qte,$id));
	}


}



?>