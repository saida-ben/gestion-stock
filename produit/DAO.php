<?php 
class DAO{
	function getPDO(){
        return new PDO('mysql:host=127.0.0.1:3307;dbname=gestion_stock','root','');
	}
	function enregistrerClient($id,$re,$li,$pu,$qte,$pa,$pv,$ca){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("insert into produit values (?,?,?,?,?,?,?,?);");
		$res->execute(array($id,$re,$li,$pu,$qte,$pa,$pv,$ca));
	}
	function listeClients(){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("SELECT * FROM produit;");
		$res->execute();
		$lst=[];
		while($ligne=$res->fetch()){
			$lst[]=new Produit($ligne["id"],$ligne["reference"],$ligne["libelle"],
			$ligne["prix_unitaire"],$ligne["quantite"]
			,$ligne["prix_achat"],$ligne["prix_vente"],$ligne["categorie"]);
		}
		return $lst;
	}
	
	function getProduit($id){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("SELECT * FROM produit where id=?;");
		$res->execute(array($id));
		if($ligne=$res->fetch()){
			return new Produit($ligne["id"],$ligne["reference"],$ligne["libelle"],$ligne["prix_unitaire"],
			$ligne["qte_initiale"],$ligne["prix_achat"],$ligne["prix_vente"],$ligne["cat_id"]);
		}
		return null;
	}
	function updateProduit($id,$reference,$libelle,$prix_unitaire,$qte_initiale,$prix_achat,$prix_vente,$categorie){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("update produit SET reference=?,libelle=?,prix_unitaire=?,qte_initiale=?,prix_achat=?,prix_vente=?,cat_id=?  where id=?; ");
		$res->execute(array($reference,$libelle,$prix_unitaire,$qte_initiale,$prix_achat,$prix_vente,$categorie,$id));
	}
}




?>