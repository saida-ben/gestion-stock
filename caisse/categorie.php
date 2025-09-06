<?php  
require_once("daoc.php");
class caisse{
	private $id;
	private $produit;
	private $prix;
	private $qte;
	function __get($prop){
		switch ($prop) {
			case 'id': return $this->id;  break;
			case 'produit': return $this->produit;  break;
			case 'prix': return $this->prix;  break;
			case 'qte': return $this->qte;  break;
		}
	}
	function __construct($id,$d,$c,$q){
			$this->id=$id;
			$this->produit=$d;
			$this->prix=$c;
			$this->qte=$q;
	}
	function save(){
		$dao=new DAOC();
		$dao->enregistrerCaisse($this->id,$this->produit,$this->prix,$this->qte);
	}
	static function listeDesCaisse(){		
		$dao=new DAOC();
		return $dao->listeCaisse();
	}
	static function getCaisse($id){		
		$dao=new DAOC();
		return $dao->getCaisse($id);
	}
	function update(){
		$dao=new DAOC();
		$dao->updateCommande($this->id,$this->num,$this->date,$this->client,$this->produit_commandee,$this->qte);
	}
	
}
?>