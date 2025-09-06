<?php  
require_once("daoc.php");
class approvisionnement{
	private $id;
	private $num;
	private $date;
	private $fournisseur;
	private $produit_commandee;
	private $qte;
	function __get($prop){
		switch ($prop) {
			case 'id': return $this->id;  break;
			case 'num': return $this->num;  break;
			case 'date': return $this->date;  break;
			case 'fournisseur': return $this->fournisseur;  break;
			case 'produit_commandee': return $this->produit_commandee;  break;
			case 'qte': return $this->qte;  break;
		}
	}
	function __construct($id,$n,$d,$f,$pc,$q){
			$this->id=$id;
			$this->num=$n;
			$this->date=$d;
			$this->fournisseur=$f;
			$this->produit_commandee=$pc;
			$this->qte=$q;
	}
	function save(){
		$dao=new DAO();
		$dao->enregistrerapp($this->id,$this->num,$this->date,$this->fournisseur,$this->produit_commandee,$this->qte);
	}
	static function listeDesapp(){		
		$dao=new DAO();
		return $dao->listeapp();
	}
	static function get($id){		
		$dao=new DAO();
		return $dao->getCommande($id);
	}
	function update(){
		$dao=new DAO();
		$dao->updateClient($this->id,$this->num,$this->date,$this->fournisseur,$this->produit_commandee,$this->qte);
	}
}
?>