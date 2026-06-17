<?php

class ControleurAccueil {
    private $billet;

    // Crée un nouvel objet Billet
    public function __construct() {
        $this->billet = new Billet();
    }

    // Affiche la liste de tous les billets du blog
    public function accueil(): void {
        try {
            $billets = $this->billet->getBillets();
            
            echo "<h1>Accueil du Blog</h1>";
            if (empty($billets)) {
                echo "<p>Aucun billet disponible.</p>";
            } else {
                foreach ($billets as $b) {
                    echo "<article>";
                    echo "<h2><a href='index.php?action=billet&id=" . $b['BIL_ID'] . "'>" . htmlspecialchars($b['BIL_TITRE']) . "</a></h2>";
                    echo "<small>Publié le " . $b['BIL_DATE'] . "</small>";
                    echo "<p>" . htmlspecialchars($b['BIL_CONTENU']) . "</p>";
                    echo "</article><hr>";
                }
            }
        } catch (Exception $e) {
            throw new Exception("Erreur lors du chargement de l'accueil : " . $e->getMessage());
        }
    }
}
