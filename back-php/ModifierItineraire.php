<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");


require_once 'connexion.php'; // votre fichier de connexion MySQL

 $data = json_decode(file_get_contents("php://input"), true);

 $oldcodeit = $data['oldcodeit']?? '';
 $newcodeit = $data['newcodeit'] ?? '';
 $villedep= $data['villedep']?? ''; 
$villearr = $data['villearr']?? '';
  

try {
    $sql ="UPDATE itineraire SET codeit=?,villedep=?,villearr=? where codeit=?";
$stmt = $conn->prepare($sql);
$stmt->execute([$newcodeit,$villedep,$villearr,$oldcodeit]);
echo json_encode(["message" => "Itinéraire modifié avec succès"]);
} catch(PDOException $e){
    json_encode(["erreur"=> $e->getmessage()]);
}
$stmt=null;
$conn=null;

?>