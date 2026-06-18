<?php
$host="localhost";
$user="root";
$password="";
$nomBase="Gestion_colis2";

try {
  $conn = new PDO("mysql:host=$host;dbname=$nomBase", $user, $password);
 
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  
} catch(PDOException $e) {
  echo "Echec de Connexion: " . $e->getMessage();
}
