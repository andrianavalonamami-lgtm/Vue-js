<?php 
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");
require_once 'connexion.php';
try {
    $sql =" SELECT idenvoi,idvoit,colis,nomEnvoyeur,emailEnvoyeur,dateEnvoi,frais,nomRecepteur,contactRecepteur FROM envoyer" ;
$result = $conn->query($sql);
$data=[];
if ($result->rowCount() > 0) {
    while ($row = $result->fetch()) {
        $data[] = [
            "idenvoi"   => $row["idenvoi"],
            "idvoit" => $row["idvoit"],
            "colis" => $row["colis"],
            "nomEnvoyeur" => $row["nomEnvoyeur"],
            "emailEnvoyeur" => $row["emailEnvoyeur"],
            "dateEnvoi" => $row["dateEnvoi"],
            "fraisEnvoi" => $row["frais"],
            "nomRecepteur" => $row["nomRecepteur"],
            "contactRecepteur" => $row["contactRecepteur"]
        ];
        
    }
    echo json_encode($data);
} else {
    echo json_encode(["message" => "0 results"]);
} 

} catch (PDOException $e){
    echo json_encode(["erreur"=>$e]);
}
$conn= null; 

?>