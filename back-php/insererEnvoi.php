<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once 'connexion.php';
 $data = json_decode(file_get_contents("php://input"), true);

 $idenvoi = $data['idenvoi'] ?? ''; 
  $idvoit = $data['idvoit'] ?? ''; 
   $colis = $data['colis'] ?? ''; 
    $nomEnvoyeur = $data['nomEnvoyeur'] ?? ''; 
     $emailEnvoyeur = $data['emailEnvoyeur'] ?? ''; 
      $dateEnvoi= $data['dateEnvoi'] ?? ''; 
       $fraisEnvoi = $data['fraisEnvoi'] ?? ''; 
        $nomRecepteur = $data['nomRecepteur'] ?? ''; 
        $contactRecepteur=$data['contact']?? '';


try {
    $sql = "INSERT INTO envoyer (idenvoi,idvoit,colis,nomEnvoyeur,emailEnvoyeur,dateEnvoi,frais,nomRecepteur,contactRecepteur) VALUES (?,?,?,?,?,?,?,?,?)";
$stmt = $conn->prepare($sql);
$stmt->execute([$idenvoi,$idvoit,$colis,$nomEnvoyeur,$emailEnvoyeur,$dateEnvoi,$fraisEnvoi,$nomRecepteur,$contactRecepteur]);

} catch (PDOException $e){
    echo json_encode(["erreur"=> $e->getMessage()]);
}
$stmt=null ;

$conn=null;


?>