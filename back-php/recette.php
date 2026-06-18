<?php 
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");
require_once 'connexion.php';
try {
    $sql =" SELECT SUM(frais) AS recette FROM envoyer" ;
$result = $conn->query($sql);
 $result->execute();
 $row=$result->fetch();
 echo json_encode(["recette Total"=>$row["recette"]?? 0]);
} catch (PDOException $e){
    echo json_encode(["erreur"=>$e->getmessage()]);
}
$conn= null ;

?>