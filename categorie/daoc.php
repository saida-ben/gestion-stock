<?php 

class DAO{
	function getPDO(){
        return new PDO('mysql:host=127.0.0.1:3307;dbname=gestion_stock','root','');
	}
	function enregistrerCat($id,$n){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("insert into categories values (?,?);");
		$res->execute(array($id,$n));
	}
	
	function listeCat(){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("SELECT * FROM categories;");
		$res->execute();
		$lst=[];
		while($ligne=$res->fetch()){
			$lst[]=new cat($ligne["id"],$ligne["nom"]);
		}
		return $lst;
	}
	
	function getCat($id){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("SELECT * FROM categories where id=?;");
		$res->execute(array($id));

		if($ligne=$res->fetch()){
			return new cat($ligne["id"],$ligne["nom"]);
		}
		return null;
	}
	function update($id,$nom){
		$pdo=$this->getPDO();
		$res=$pdo->prepare("update categories SET nom=? where id=?; ");
		$res->execute(array($nom,$id));
	}


}



?>