<?php
// Inclusions absolues des fichiers du même dossier pour éviter les pertes de chemins
require_once dirname(__FILE__) . '/ControlleurAccueil.php';
require_once dirname(__FILE__) . '/ControlleurBillet.php';

class Routeur {
    private $ctrlAccueil;
    private $ctrlBillet;

    // Crée deux nouveaux objets ControleurAccueil et ControleurBillet
    public function __construct() {
        $this->ctrlAccueil = new ControleurAccueil();
        $this->ctrlBillet = new ControleurBillet();
    }

    // Route une requête entrante : exécute l'action associée
    public function routerRequete(): void {
        try {
            if (isset($_GET['action'])) {
                $action = $_GET['action'];

                if ($action === 'billet') {
                    // Lecture sécurisée de l'ID du billet dans le tableau $_GET
                    $idBillet = intval($this->getParametre($_GET, 'id'));
                    $this->ctrlBillet->billet($idBillet);
                } 
                elseif ($action === 'commenter') {
                    // Lecture sécurisée des données du formulaire dans le tableau $_POST
                    $auteur = $this->getParametre($_POST, 'auteur');
                    $contenu = $this->getParametre($_POST, 'contenu');
                    $idBillet = intval($this->getParametre($_POST, 'id'));
                    
                    $this->ctrlBillet->commenter($auteur, $contenu, $idBillet);
                } 
                else {
                    throw new Exception("Action '$action' non valide.");
                }
            } else {
                // Action par défaut : affichage de l'accueil
                $this->ctrlAccueil->accueil();
            }
        } catch (Exception $e) {
            $this->erreur($e->getMessage());
        }
    }

    // Affiche une erreur de manière propre
    private function erreur(string $msgErreur): void {
        echo "<h2>Une erreur est survenue</h2>";
        echo "<p style='color: red;'>" . htmlspecialchars($msgErreur) . "</p>";
        echo "<p><a href='index.php'>Retour à l'accueil</a></p>";
    }

    // Recherche un paramètre dans un tableau global et lève une exception s'il est absent
    private function getParametre(array $tableau, string $nom): string {
        if (isset($tableau[$nom]) && trim($tableau[$nom]) !== "") {
            return trim($tableau[$nom]);
        } else {
            throw new Exception("Le paramètre '$nom' est absent ou invalide.");
        }
    }
}
