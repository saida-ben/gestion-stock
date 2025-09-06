<?php  
require_once("DAO.php");
class Produit{
	private $id;
	private $reference;
	private $libelle;
	private $prix_unitaire;
	private $qte_initiale;
	private $prix_achat;
	private $prix_vente;
	private $categorie;
	function __get($prop){
		switch ($prop) {
			case 'id': return $this->id;  break;			
			case 'reference': return $this->reference;  break;
			case 'libelle': return $this->libelle;  break;
			case 'prix_unitaire': return $this->prix_unitaire;  break;
			case 'qte_initiale': return $this->qte_initiale;  break;
			case 'prix_achat': return $this->prix_achat;  break;
			case 'prix_vente': return $this->prix_vente;  break;
			case 'categorie': return $this->categorie;  break;
		}
	}
	function __construct($id,$re,$li,$pu,$qte,$pa,$pv,$ca){
		    $this->id=$id;
			$this->reference=$re;
			$this->libelle=$li;
			$this->prix_unitaire=$pu;
			$this->qte_initiale=$qte;
			$this->prix_achat=$pa;
			$this->prix_vente=$pv;
			$this->categorie=$ca;
	}
	function save(){
		$dao=new DAO();
		$dao->enregistrerClient($this->id,$this->reference,$this->libelle,$this->prix_unitaire
		,$this->qte_initiale,$this->prix_achat,$this->prix_vente,$this->categorie);
	}
	static function listeDesClients(){		
		$dao=new DAO();
		return $dao->listeClients();
	}
	static function getProduit($id){		
		$dao=new DAO();
		return $dao->getProduit($id);
	}
	function update(){
		$dao=new DAO();
		$dao->updateProduit($this->id,$this->reference,$this->libelle,$this->prix_unitaire
		,$this->qte_initiale,$this->prix_achat,$this->prix_vente,$this->categorie);
	}
}
?>