<?php 
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");
require_once 'connexion.php';

 $var= $_GET['variable'] ?? '';
 $var="%".$var."%";
try {
    $sql ="SELECT envoyer.idenvoi,envoyer.colis,envoyer.dateEnvoi,envoyer.nomEnvoyeur,envoyer.nomRecepteur,envoyer.contactRecepteur from envoyer where  idenvoi LIKE ? OR Colis LIKE ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$var,$var]);
$data=[];
if ($stmt->rowCount() > 0) {
    while ($row = $stmt->fetch()) {
        $data[] = [
            "idenvoi"   => $row["idenvoi"],
            "colis" => $row["colis"],
            "nomEnvoyeur" => $row["nomEnvoyeur"],
            "dateEnvoi" => $row["dateEnvoi"],
            "nomRecepteur" => $row["nomRecepteur"],
            "contactRecepteur"=>$row["contactRecepteur"]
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



