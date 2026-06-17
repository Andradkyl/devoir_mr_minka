<?php

// Inclusions absolues sécurisées vers le dossier Modele
require_once dirname(dirname(__FILE__)) . '/Modele/Billet.php';
require_once dirname(dirname(__FILE__)) . '/Modele/Commentaire.php';


class ControleurBillet {
    private $billet;
    private $commentaire;

    // Crée deux nouveaux objets Billet et Commentaire
    public function __construct() {
        $this->billet = new Billet();
        $this->commentaire = new Commentaire();
    }

    // Affiche les détails sur un billet et ses commentaires
    public function billet(int $idBillet): void {
        // Récupération des données du modèle
        $billet = $this->billet->getBillet($idBillet);
        $commentaires = $this->commentaire->getCommentaires($idBillet);

        // Affichage du billet
        echo "<h1>" . htmlspecialchars($billet['BIL_TITRE']) . "</h1>";
        echo "<small>Publié le " . $billet['BIL_DATE'] . "</small>";
        echo "<p>" . htmlspecialchars($billet['BIL_CONTENU']) . "</p>";
        echo "<p><a href='index.php'>← Retour à l'accueil</a></p>";
        
        echo "<hr><h3>Commentaires</h3>";
        
        // Formulaire d'ajout de commentaire
        echo '
        <form method="post" action="index.php?action=commenter">
            <input type="hidden" name="id" value="' . $idBillet . '" />
            <p><input type="text" name="auteur" placeholder="Votre pseudo" required /></p>
            <p><textarea name="contenu" placeholder="Votre commentaire" required></textarea></p>
            <p><button type="submit">Envoyer</button></p>
        </form>
        ';

        // Liste des commentaires existants
        if (empty($commentaires)) {
            echo "<p>Aucun commentaire pour le moment.</p>";
        } else {
            foreach ($commentaires as $c) {
                echo "<p><strong>" . htmlspecialchars($c['COM_AUTEUR']) . "</strong> (" . $c['COM_DATE'] . ") :<br>";
                echo htmlspecialchars($c['COM_CONTENU']) . "</p>";
            }
        }
    }

    // Ajoute un commentaire à un billet puis redirige vers l'affichage du billet
    public function commenter(string $auteur, string $contenu, int $idBillet): void {
        // Sauvegarde du commentaire via le modèle
        $this->commentaire->ajouterCommentaire($auteur, $contenu, $idBillet);
        
        // Redirection HTTP pour éviter de renvoyer le formulaire en cas d'actualisation de la page
        header("Location: index.php?action=billet&id=" . $idBillet);
        exit();
    }
}
