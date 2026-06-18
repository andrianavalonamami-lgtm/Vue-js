<?php 
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}
require_once 'connexion.php' ;
try {
    $sql =" SELECT idvoit,Design,codeit,frais FROM voiture" ;
$result = $conn->query($sql);

$data=[];

if ($result && $result->rowCount() > 0) {
    while ($row = $result->fetch()) {
        $data[] = [
            "idvoit"   => $row["idvoit"],
            "Design" => $row["Design"],
            "codeit"=>$row["codeit"],
            "fraisVoiture" => $row["frais"]
            
        ];
    }
    echo json_encode($data);
} else {
    echo json_encode(["message" => "0 results"]);
} 
} catch(PDOException $e){
    echo json_encode(["erreur"=>$e]);
}

?>