<?php  
require_once("daoc.php");
class categorie{
	private $id;
	private $num;
	private $date;
	private $produit_commandee;
	private $client;
	private $qte;
	function __get($prop){
		switch ($prop) {
			case 'id': return $this->id;  break;
			case 'num': return $this->num;  break;
			case 'date': return $this->date;  break;
			case 'produit_commandee': return $this->produit_commandee;  break;
			case 'client_id': return $this->client;  break;
			case 'qte': return $this->qte;  break;
		}
	}
	function __construct($id,$n,$d,$c,$pc,$q){
			$this->id=$id;
			$this->num=$n;
			$this->date=$d;
			$this->produit_commandee=$pc;
			$this->client=$c;
			$this->qte=$q;
	}
	function save(){
		$dao=new DAOC();
		$dao->enregistrerCategorie($this->id,$this->num,$this->date,$this->produit_commandee,$this->client,$this->qte);
	}
	static function listeDesCommande(){		
		$dao=new DAOC();
		return $dao->listeCommande();
	}
	static function getCommande($id){		
		$dao=new DAOC();
		return $dao->getCommande($id);
	}
	function update(){
		$dao=new DAOC();
		$dao->updateCommande($this->id,$this->num,$this->date,$this->produit_commandee,$this->client,$this->qte);
	}
	
}
?>