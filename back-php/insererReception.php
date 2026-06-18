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

 $idRecept = $data['idReception'] ?? ''; 
  $idenvoi = $data['idenvoi'] ?? ''; 
   $dateReception = $data['dateReception'] ?? ''; 


try {
    $sql = "INSERT INTO recevoir (idrecept,idenvoi,dateRecept) VALUES (?,?,?)";
$stmt = $conn->prepare($sql);
$stmt->execute([$idRecept,$idenvoi,$dateReception]);

} catch (PDOException $e){
    echo json_encode(["erreur"=> $e->getMessage()]);
}
$data=[];
try{
    $sql=" SELECT envoyer.emailEnvoyeur from envoyer,recevoir where recevoir.idenvoi = envoyer.idenvoi and recevoir.idenvoi=?";
    $stmt = $conn->prepare($sql);
$stmt->execute([$idenvoi]);
if ($stmt->rowCount() > 0) {
    while ($row = $stmt->fetch()) {
        $data[] = [
            "emailEnvoyeur"   => $row["emailEnvoyeur"],
           
        ];
    }
    echo json_encode($data);
    }
}catch (PDOException $e){
    echo json_encode(["erreur"=> $e->getMessage()]);
}


$stmt=null ;

$conn=null;

$to = $data[0]["emailEnvoyeur"];
$objet = "Colis";
$texte = "Votre colis a bien ete envoye";
$headers = "From: hobianarakotohavana@gmail.com" . "\r\n" .
"CC: somebodyelse@example.com";
$email="hobianarakotohavana@gmail.com";
/*if(empty($to)){
    echo json_encode(["message"=>"le Compte ne possede pas de compte Email"]);
}
else{
    if(mail($to,$objet,$texte,$headers)){
        echo json_encode(["message "=>"email envoye"]);
    }
    else {
        echo json_encode(["message"=>"tsy lasa!"]);
    }
        
}*/
if(@mail($to,$objet,$texte,"From:$email \nReply-To:$email \n")){
    echo json_encode(["message"=>"lasa"]);
}
else{
    echo json_encode(["message"=>"tsy netyyyy"]);
}



?>