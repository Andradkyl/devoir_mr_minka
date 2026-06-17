<?php
require_once 'Database.php';

$database = new Database();
$db = $database->getConnection();

if ($db) {
    try {

        $sqlCreateDb = "CREATE DATABASE IF NOT EXISTS devoir 
                        CHARACTER SET utf8mb4 
                        COLLATE utf8mb4_unicode_ci;";
        $db->exec($sqlCreateDb);
        echo "1. Base de données 'devoir' vérifiée ou créée.<br>";

        $sqlCreateTable = "CREATE TABLE IF NOT EXISTS  devoir.t_billets (
        BIL_ID INT AUTO_INCREMENT PRIMARY KEY,
        BIL_DATE TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        BIL_TITRE VARCHAR(150) NOT NULL,
        BIL_CONTENU VARCHAR(200) NOT NULL
        ) ENGINE=InnoDB;";

        $sqlCreateTable2 = "CREATE TABLE IF NOT EXISTS  devoir.t_commentaires (
        COM_ID INT AUTO_INCREMENT PRIMARY KEY,
        COM_DATE TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        COM_AUTEUR VARCHAR(30) NOT NULL,
        COM_CONTENU VARCHAR(60) NOT NULL,
        BIL_ID  INT NOT NULL,

        CONSTRAINT FK_commentaires_billets 
            FOREIGN KEY (BIL_ID) REFERENCES devoir.t_billets(BIL_ID)
            ON DELETE CASCADE
        ) ENGINE=InnoDB;";


        $db -> exec($sqlCreateTable);
        echo "La table t_billets a été créer";
        $db -> exec($sqlCreateTable2);
        echo "La table t_commentaires a été créer";
    } catch(PDOException $e) {
        echo "Erreur lors de la creation de la table, ". $e->getMessage();

    }
}

?>
