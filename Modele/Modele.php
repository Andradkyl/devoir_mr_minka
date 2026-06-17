<?php

abstract class Modele {

    /**
     * Objet PDO partagé par toutes les classes filles (Pattern Singleton)
     * @var PDO|null
     */
    private static $bdd;

    /**
     * Exécute une requête SQL, qu'elle soit directe ou préparée
     * 
     * @param string $sql La requête SQL à exécuter
     * @param array|null $params Les paramètres de la requête (optionnel)
     * @return PDOStatement Le résultat de la requête
     */
    protected function executerRequete(string $sql, ?array $params = null): PDOStatement {
        if ($params === null) {
            // Requête directe (si aucune variable SQL à sécuriser)
            $resultat = $this->getBdd()->query($sql);
        } else {
            // Requête préparée (protection native contre les injections SQL)
            $resultat = $this->getBdd()->prepare($sql);
            $resultat->execute($params);
        }
        return $resultat;
    }

    /**
     * Initialise et centralise la connexion unique à la base de données via l'API PDO
     * 
     * @return PDO l'objet de connexion PDO
     */
    private function getBdd(): PDO {
        if (self::$bdd === null) {
            // Configuration des paramètres d'accès
            $host     = "localhost";
            $dbname   = "devoir programmation web";
            $username = "Andrad07";
            $password = "ANDY07";

            try {
                // Chaîne de connexion DSN avec encodage UTF-8 sécurisé
                $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
                
                // Instanciation de l'API PDO avec options de sécurité
                self::$bdd = new PDO($dsn, $username, $password, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,              // Lève des exceptions en cas d'erreur SQL
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // Retourne les résultats sous forme de tableaux associatifs
                    PDO::ATTR_EMULATE_PREPARES => false                       // Utilise les vraies requêtes préparées du serveur MySQL
                ]);
            } catch (PDOException $e) {
                // Arrêt du script et affichage propre de l'erreur en cas d'échec de connexion
                die("Erreur de connexion centralisée à la base de données : " . $e->getMessage());
            }
        }
        return self::$bdd;
    }
}
