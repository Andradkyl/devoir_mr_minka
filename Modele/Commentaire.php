<?php

require_once dirname(__FILE__) . '/Modele.php';
class Commentaire extends Modele {

    /**
     * Renvoie la liste des commentaires associés à un billet spécifique
     * 
     * @param int $idBillet Identifiant unique du billet parent
     * @return array Tableau associatif contenant les commentaires liés
     */
    public function getCommentaires(int $idBillet): array {
        $sql = "SELECT COM_ID, COM_DATE, COM_AUTEUR, COM_CONTENU, BIL_ID 
                FROM t_commentaires 
                WHERE BIL_ID = ? 
                ORDER BY COM_ID DESC";
        $resultat = $this->executerRequete($sql, [$idBillet]);
        return $resultat->fetchAll();
    }

    /**
     * Ajoute un nouveau commentaire associé à un billet dans la base de données
     * 
     * @param string $auteur Nom ou pseudonyme de l'auteur du commentaire
     * @param string $contenu Corps textuel du commentaire
     * @param int $idBillet Identifiant du billet auquel le commentaire se rattache
     * @return void
     */
    public function ajouterCommentaire(string $auteur, string $contenu, int $idBillet): void {
        $sql = "INSERT INTO t_commentaires (COM_AUTEUR, COM_CONTENU, BIL_ID) 
                VALUES (?, ?, ?)";
        
        // Exécution de la requête d'insertion avec protection native contre les injections
        $this->executerRequete($sql, [$auteur, $contenu, $idBillet]);
    }
}
