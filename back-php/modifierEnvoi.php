<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");


require_once 'connexion.php'; // votre fichier de connexion MySQL

 $data = json_decode(file_get_contents("php://input"), true);

 $oldidenvoi = $data['oldidenvoi']?? '';
 $newidenvoi= $data['newidenvoi'] ?? '';
 $idvoit= $data['idvoit']?? ''; 
$colis = $data['colis']?? '';
$nomEnvoyeur=$data['nomEnvoyeur']?? '';
$emailEnvoyeur=$data['emailEnvoyeur']?? '';
$dateEnvoi=$data['dateEnvoi']?? '';
$fraisEnvoi=$data['fraisEnvoi']?? '';
$nomRecepteur=$data['nomRecepteur']?? '';
$contactRecepteur=$data['contactRecepteur']?? '';
  

try {
    $sql ="UPDATE envoyer SET idenvoi=?,idvoit=?,colis=?,nomEnvoyeur=?,emailEnvoyeur=?,dateEnvoi=?,frais=?,nomRecepteur=?,contactRecepteur=? WHERE idenvoi=?"; 
$stmt = $conn->prepare($sql);
$stmt->execute([$newidenvoi,$idvoit,$colis,$nomEnvoyeur,$emailEnvoyeur,$dateEnvoi,$fraisEnvoi,$nomRecepteur,$contactRecepteur,$oldidenvoi]);
echo json_encode(["message" => "envoyer modifié avec succès"]);
} catch(PDOException $e){
    json_encode(["erreur"=> $e->getmessage()]);
}
$stmt=null;
$conn=null;

?>