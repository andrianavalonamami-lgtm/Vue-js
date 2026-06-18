<?php 
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");
require 'fpdf.php';
require_once 'connexion.php';
$idenvoi=$_GET['idenvoi'] ?? '';
try {
    $sql ="SELECT envoyer.idenvoi,envoyer.dateEnvoi ,envoyer.nomEnvoyeur,voiture.idvoit ,itineraire.villedep,itineraire.villearr,envoyer.colis,envoyer.frais,envoyer.nomRecepteur,envoyer.contactRecepteur from itineraire,envoyer,voiture where envoyer.idvoit=voiture.idvoit and voiture.codeit=itineraire.codeit and envoyer.idenvoi = ? " ;
$stmt = $conn->prepare($sql);
$stmt->execute([$idenvoi]);
$data=[];

if ($stmt->rowCount() > 0) {
    while ($row = $stmt->fetch()) {
        $data[] = [
            "idenvoi"   => $row["idenvoi"],
            "dateEnvoi" => $row["dateEnvoi"],
            "nomEnvoyeur" => $row["nomEnvoyeur"],
            "idvoit" => $row["idvoit"],
            "villedep" => $row["villedep"],
            "villearr" => $row["villearr"],
            "colis" => $row["colis"],
            "frais" => $row["frais"],
            "nomRecepteur" => $row["nomRecepteur"],
            "contactRecepteur" => $row["contactRecepteur"]
        ];
    }
    echo json_encode($data);
} else {
    echo json_encode(["message" => "0 results"]);
} 

} catch (PDOException $e){
    echo json_encode(["erreur"=>$e->getmessage()]);
}
$conn= null;
$numeroEnvoi = $data[0]["idenvoi"] ;
$dateEnvoi=$data[0]["dateEnvoi"];
$nomEnvoyeur =$data[0]["nomEnvoyeur"];
$idvoit=$data[0]["idvoit"];
$villedep=$data[0]["villedep"];
$villearr=$data[0]["villearr"];
$colis =$data[0]["colis"];
$frais=$data[0]["frais"];
$nomRecepteur = $data[0]["nomRecepteur"];
$contactRecepteur =$data[0]["contactRecepteur"];

// 1. Création d'un nouvel objet PDF
$pdf = new FPDF();
$pdf->AddPage();

// 2. Définition de la police (Arial, Gras, taille 16)
$pdf->SetFont('Arial', 'B', 16);

// 3. Écriture du texte (Largeur, Hauteur, Texte)
$pdf->Cell(40, 10, "Recu numero : " . $numeroEnvoi,0,1,'C');
$pdf->SetFont('Arial', '', 11);
$pdf->Ln(15);
$pdf->Cell(100,10,"Date d'envoi : " . $dateEnvoi);
$pdf->Ln(15);
$pdf->Cell(100,10,"Voiture  : " . $idvoit . "/ Destination = ".$villedep."->".$villearr);
$pdf->Ln(15);
$pdf->Cell(100,10,"colis : " . $colis);
$pdf->Ln(15);
$pdf->Cell(100,10,"frais : " . $frais);
$pdf->Ln(15);
$pdf->Cell(100,10,"Nom du Recepteur  : " . $nomRecepteur);
$pdf->Ln(15);
$pdf->Cell(100,10,"contact du Recepteur : " . $contactRecepteur);
$pdf->Ln(15);

// 4. Sauvegarde du fichier sur le serveur sous le nom "recu.pdf"
$pdf->Output('F', 'recu'.$numeroEnvoi.'.pdf');


?>