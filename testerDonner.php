<?php
require_once 'Database.php';

$database = new Database();
$db = $database->getConnection();

if ($db) {
    try {
        // Sélection explicite de la base de données
        $db->exec("USE devoir;");

        // -------------------------------------------------------------
        // 1. Insertion des 3 Billets (Articles)
        // -------------------------------------------------------------
        $sqlBillet = "INSERT INTO t_billets (BIL_TITRE, BIL_CONTENU) VALUES (:titre, :contenu);";
        $stmtBillet = $db->prepare($sqlBillet);

        // Billet 1
        $stmtBillet->execute([
            'titre' => 'Découverte de PHP 8',
            'contenu' => 'PHP 8 apporte de nombreuses nouveautés très puissantes.'
        ]);
        $idBillet1 = $db->lastInsertId(); // Récupère l'ID généré pour ce billet

        // Billet 2
        $stmtBillet->execute([
            'titre' => 'Maîtriser MySQL',
            'contenu' => 'Les clés étrangères permettent de lier vos tables proprement.'
        ]);
        $idBillet2 = $db->lastInsertId();

        // Billet 3
        $stmtBillet->execute([
            'titre' => 'Le Guide de la POO',
            'contenu' => 'La programmation orientée objet rend le code réutilisable.'
        ]);
        $idBillet3 = $db->lastInsertId();

        echo "✅ 3 billets insérés avec succès !<br>";

        // -------------------------------------------------------------
        // 2. Insertion des 3 Commentaires (liés aux billets via les IDs)
        // -------------------------------------------------------------
        $sqlCommentaire = "INSERT INTO t_commentaires (COM_AUTEUR, COM_CONTENU, BIL_ID) 
                           VALUES (:auteur, :contenu, :bil_id);";
        $stmtCommentaire = $db->prepare($sqlCommentaire);

        // Commentaire 1 (lié au Billet 1)
        $stmtCommentaire->execute([
            'auteur' => 'Alice',
            'contenu' => 'Super article ! J\'adore JIT.',
            'bil_id' => $idBillet1
        ]);

        // Commentaire 2 (lié au Billet 2)
        $stmtCommentaire->execute([
            'auteur' => 'Yoshi',
            'contenu' => 'Le tutoriel m\'a sauvé de l\'erreur 1524.',
            'bil_id' => $idBillet2
        ]);

        // Commentaire 3 (lié au Billet 3)
        $stmtCommentaire->execute([
            'auteur' => 'Bob',
            'contenu' => 'Les classes en PHP sont très intuitives.',
            'bil_id' => $idBillet3
        ]);

        echo " 3 commentaires insérés et reliés aux billets avec succès !<br>";

    } catch(PDOException $e) {
        echo " Erreur lors de l'insertion des données : " . $e->getMessage();
    }
}
?>
