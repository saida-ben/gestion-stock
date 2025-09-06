
<?php
require_once("functionc.php");
class COM{
	static function getPDO(){
	   return new PDO("mysql:host=localhost;dbname=mini_projet_skh","root","");
   }
   function enregistrercommande($n,$c,$p,$q){
	   $pdo=$this->getPDO();
	   $res=$pdo->prepare("insert into command (date_com,idclient,idprd,quantite) values (?,?,?,?);");
	   $res->execute(array($n,$c,$p,$q));
   }
   
   static function  supprimerPersonne($numcom){
	   $pdo=COM::getPDO();
	   $res=$pdo->prepare("delete from command where numcom=?;");
	   $res->execute(array($numcom));
   }
   function listecommande(){
	   $pdo=$this->getPDO();
	   $res=$pdo->prepare("SELECT * FROM command;");
	   $res->execute();
	   $lst=[];
	   while($ligne=$res->fetch()){
		   $lst[]=new commande($ligne["numcom"],$ligne["date_com"],$ligne["idclient"],$ligne["idprd"],$ligne["quantite"]);
	   }
	   return $lst;
   }
   





   static function  updatecommande($numcom,$date_com,$idclient,$idprd,$quantite){
	   $pdo=COM::getPDO();
	   $res=$pdo->prepare("update command SET date_com=?,idclien=?,idprd=?,quantite=?  where numcom=?;");
	   $res->execute(array($date_com,$numcom,$idclient,$idprd,$quantite));
   }


	function  getcommande($numcom){
	   $pdo=$this->getPDO();
	   $res=$pdo->prepare("select * from commande where numcom=?;");
	   $res->execute(array($numcom));
	   if($row=$res->fetch()){
		   return new commande($row["numcom"],$row["date_com"],$row["idclient"],$row["idprd"],$row["quantite"]);
	   }
	   return null;
   }

   function rechercherCOM($date_com){
	$pdo=$this->getPDO();
	/*$pdostat = $pdo->prepare("select * from command where date_com='$date_com'  ") ;*/

	  echo "<form class='f' style='font-size :18px;'>";

	$r1="select * from command where date_com='$date_com' ";
	$rep = $pdo->query($r1);
		echo "<table border=1 ;border:solid; style='font-size: 16px ;
			border-radius: 5px ;  '>
			<tr> 
			<th>date_com</th>
			<th>quantite</th>
			<th>idclient</th>
			<th>idprd</th>
		

			</tr>";
		while($i=$rep->fetch()){
			
			echo "<tr>";
			echo "<td>".$i['date_com']."</td>" ;
			echo "<td>".$i['quantite']."</td>" ;
			echo "<td>".$i['idclient']."</td>" ;
			echo "<td>".$i['idprd']."</td>" ;
			echo "</tr>";

			
		}echo "</table>";
		echo"</form>";


				
}
}
?>

