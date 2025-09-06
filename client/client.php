<?php  
require_once("daoc.php");
class Client{
	private $id;
	private $nom;
	private $adresse;
	private $telephone;
	private $email;
	function __get($prop){
		switch ($prop) {
			case 'id': return $this->id;  break;
			case 'nom': return $this->nom;  break;
			case 'adresse': return $this->adresse;  break;
			case 'telephone': return $this->telephone;  break;
			case 'email': return $this->email;  break;
		}
	}
	function __construct($id,$n,$a,$t,$e){
			$this->id=$id;
			$this->nom=$n;
			$this->adresse=$a;
			$this->telephone=$t;
			$this->email=$e;
	}
	function save(){
		$dao=new DAO();
		$dao->enregistrerClient($this->nom,$this->adresse,$this->telephone,$this->email);
	}
	static function listeDesClients(){		
		$dao=new DAO();
		return $dao->listeClients();
	}
	static function getClient($id){		
		$dao=new DAO();
		return $dao->getClient($id);
	}
	function update(){
		$dao=new DAO();
		$dao->updateClient($this->id,$this->nom,$this->adresse,$this->telephone,$this->email);
	}
}
?>