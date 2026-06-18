<?php 
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");
require_once 'connexion.php';

 $date1= $_GET['date1'] ?? '';
 $date2= $_GET['date2'] ?? '';
 /* $date1="'".$date1."'";
 $date2="'".$date2."'";*/
try {
    $sql ="SELECT envoyer.idenvoi,envoyer.colis,envoyer.dateEnvoi,envoyer.nomEnvoyeur,envoyer.nomRecepteur,envoyer.contactRecepteur   from envoyer where dateEnvoi BETWEEN  ? AND ? ";
$stmt = $conn->prepare($sql);
$stmt->execute([$date1,$date2]);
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
    echo json_encode(["message" => $date1]);
} 

} catch (PDOException $e){
    echo json_encode(["erreur"=>$e->getmessage()]);
}
$conn= null; 

?>



