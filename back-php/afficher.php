<?php 
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");
require_once 'connexion.php';
try {
    $sql =" SELECT codeit, villedep, villearr FROM itineraire" ;
$result = $conn->query($sql);

$data=[];

if ($result->rowCount() > 0) {
    while ($row = $result->fetch()) {
        $data[] = [
            "codeit"   => $row["codeit"],
            "villedep" => $row["villedep"],
            "villearr" => $row["villearr"]
        ];
    }
    echo json_encode($data);
} else {
    echo json_encode(["message" => "0 results"]);
} 

} catch (PDOException $e){
    echo json_encode(["erreur"=>$e]);
}
$conn= null ;


































/*
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}
require_once 'connexion.php' ;
$sql =" SELECT codeit, villedep, villearr FROM itineraire" ;
$result = $conn->query($sql);

$data=[];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            "codeit"   => $row["codeit"],
            "villedep" => $row["villedep"],
            "villearr" => $row["villearr"]
        ];
    }
    echo json_encode($data);
} else {
    echo json_encode(["message" => "0 results"]);
} */

?>