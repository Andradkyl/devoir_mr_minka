<?php

require_once dirname(__FILE__) . '/Modele.php';

class Billet extends Modele {

    /**
     * Renvoie la liste de tous les billets du blog, triés du plus récent au plus ancien
     * 
     * @return array Tableau associatif contenant tous les billets
     */
    public function getBillets(): array {
        $sql = "SELECT BIL_ID, BIL_DATE, BIL_TITRE, BIL_CONTENU 
                FROM t_billets 
                ORDER BY BIL_ID DESC";
        $resultat = $this->executerRequete($sql);
        return $resultat->fetchAll();
    }

    /**
     * Renvoie les informations spécifiques d'un billet ciblé par son identifiant
     * 
     * @param int $idBillet Identifiant unique du billet
     * @return array Tableau associatif contenant les données du billet
     * @throws Exception Si aucun billet ne correspond à l'identifiant
     */
    public function getBillet(int $idBillet): array {
        $sql = "SELECT BIL_ID, BIL_DATE, BIL_TITRE, BIL_CONTENU 
                FROM t_billets 
                WHERE BIL_ID = ?";
        $resultat = $this->executerRequete($sql, [$idBillet]);
        
        if ($resultat->rowCount() === 1) {
            return $resultat->fetch();
        } else {
            throw new Exception("Aucun billet ne correspond à l'identifiant '$idBillet'.");
        }
    }
}
