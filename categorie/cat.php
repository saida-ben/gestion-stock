<?php  
require_once("daoc.php");
class cat{
	private $id;
	private $nom;
	function __get($prop){
		switch ($prop) {
			case 'id': return $this->id;  break;
			case 'nom': return $this->nom;  break;
		}
	}
	function __construct($id,$n){
			$this->id=$id;
			$this->nom=$n;

	}
	function save(){
		$dao=new DAO();
		$dao->enregistrerCat($this->id,$this->nom);
	}
	static function listedecat(){		
		$dao=new DAO();
		return $dao->listeCat();
	}
	static function getCat($id){		
		$dao=new DAO();
		return $dao->getCat($id);
	}
	
	function update(){
		$dao=new DAO();
		$dao->update($this->id,$this->nom);
	}
}
?>