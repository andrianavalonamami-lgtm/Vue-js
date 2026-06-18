<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");


require_once 'connexion.php'; // votre fichier de connexion MySQL

 $data = json_decode(file_get_contents("php://input"), true);

 $oldidvoit = $data['oldidvoit']?? '';
 $newidvoit = $data['newidvoit'] ?? '';
 $design= $data['Design']?? ''; 
$frais = $data['fraisVoiture']?? '';
$codeit=$data['codeit']?? '';
  

try {
    $sql ="UPDATE voiture SET idvoit=?,Design=?,codeit=?,fraisVoiture=? where idvoit=?";
$stmt = $conn->prepare($sql);
$stmt->execute([$newidvoit,$design,$codeit,$frais,$oldidvoit]);
echo json_encode(["message" => "Voiture modifié avec succès"]);
} catch(PDOException $e){
    json_encode(["erreur"=> $e->getmessage()]);
}
$stmt=null;
$conn=null;

?>