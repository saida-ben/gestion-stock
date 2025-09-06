<?php 

class DAO{
	function getPDO(){
        return new PDO('mysql:host=127.0.0.1:3307;dbname=gestion_stock','root','');
	}
	function enregistrerapp($id,$n,$d,$f,$pc,$q){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("insert into approvisionnement values (?,?,?,?,?,?);");
		$res->execute(array($id,$n,$d,$f,$pc,$q));
	}
	function listeapp(){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("SELECT * FROM approvisionnement;");
		$res->execute();
		$lst=[];
		while($ligne=$res->fetch()){
			$lst[]=new approvisionnement($ligne["id"],$ligne["num"],$ligne["date"],$ligne["fournisseur"],$ligne["produit_commandee"],$ligne["qte"]);
		}
		return $lst;
	}
	


	function getCommande($id){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("SELECT * FROM approvisionnement where id=?;");
		$res->execute(array($id));

		if($ligne=$res->fetch()){
			return new approvisionnement($ligne["id"],$ligne["num"],$ligne["date"],$ligne["fournisseur"],$ligne["produit_commandee"],$ligne["qte"]);
		}
		return null;
	}
	function updateClient($id,$num,$date,$fournisseur,$produit_commandee,$qte){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("update approvisionnement SET num=?,date=?,fournisseur=?,produit_commandee=?,qte=? where id=?; ");
		$res->execute(array($num,$date,$fournisseur,$produit_commandee,$qte,$id));
	}


}



?>