<?php 
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");
require_once 'connexion.php';
try {
    $sql =" SELECT idrecept,idenvoi,dateRecept FROM recevoir" ;
$result = $conn->query($sql);

$data=[];

if ($result->rowCount() > 0) {
    while ($row = $result->fetch()) {
        $data[] = [
            "idReception"   => $row["idrecept"],
            "idenvoi" => $row["idenvoi"],
            "dateReception" => $row["dateRecept"]
            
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