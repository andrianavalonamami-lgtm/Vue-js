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

 $idvoit = $data['idvoit'] ?? ''; 
$Design = $data['Design']?? '';  
$frais = $data['fraisVoiture']?? '';
$codeit=$data['codeitVoiture'] ?? '';

try {
    $sql = "INSERT INTO voiture (idvoit,Design,frais,codeit)  VALUES (?,?,?,?)";
$stmt = $conn->prepare($sql);

$stmt->execute([$idvoit,$Design,$frais,$codeit]);

} catch (PDOException $e){
    echo json_encode(["erreur"=>$e]);
}
$stmt=null ;

$conn=null;


?>