<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");


require_once 'connexion.php'; // votre fichier de connexion MySQL

 $data = json_decode(file_get_contents("php://input"), true);

 $oldidRecept = $data['oldidRecept']?? '';
 $newidRecept = $data['newidRecept'] ?? '';
 $idenvoi= $data['idenvoi']?? ''; 
$dateRecept = $data['dateReception']?? '';
  

try {
    $sql ="UPDATE recevoir SET idrecept=?,idenvoi=?,dateRecept=? where idrecept=?";
$stmt = $conn->prepare($sql);
$stmt->execute([$newidRecept,$idenvoi,$dateRecept,$oldidRecept]);
echo json_encode(["message" => "Itinéraire modifié avec succès"]);
} catch(PDOException $e){
    json_encode(["erreur"=> $e->getmessage()]);
}
$stmt=null;
$conn=null;

?>