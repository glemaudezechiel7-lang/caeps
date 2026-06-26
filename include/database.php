<?php 
require_once dirname(__FILE__,2) . "/config/setting.php";
// fichier pour gérer la connexion à la base de données et la création des tables
function getDBConnect()
{
   
    try {
        //permet de se connecter à la base de données
        $dns = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";port=" . DB_PORT;
        //on utilise PDO pour se connecter à la base de données
        $pdo = new PDO($dns, DB_USER, DB_PASS);
        //on configure PDO pour afficher les erreurs
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        //on retourne la connexion à la base de données
       
        return $pdo;
        
    } catch (PDOException $e) {
        //en cas d'erreur de connexion, on affiche un message d'erreur
        echo "Erreur de connexion: " . $e->getMessage();
    }
    return null;
}





?>