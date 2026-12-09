<?php
class UserModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance();
    }

    // Vérifie les identifiants. Renvoie l'utilisateur ou false.
    public function checkLogin($login, $mdp) {
        $stmt = $this->pdo->prepare("SELECT * FROM utilisateur WHERE login = ?");
        $stmt->execute([$login]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$user) {
            return false;
        }

        if (password_verify($mdp, $user['mdp'])) {
            if (password_needs_rehash($user['mdp'], PASSWORD_DEFAULT)) {
                $this->changerMotDePasse($user['id_utilisateur'], $mdp);
            }
            return $user;
        }

        // Ancien format (SHA-256 sans sel) : accepté une dernière fois puis converti automatiquement.
        if (hash_equals($user['mdp'], hash('sha256', $mdp))) {
            $this->changerMotDePasse($user['id_utilisateur'], $mdp);
            return $user;
        }

        return false;
    }

    private function changerMotDePasse($id_utilisateur, $mdp) {
        $stmt = $this->pdo->prepare("UPDATE utilisateur SET mdp = ? WHERE id_utilisateur = ?");
        $stmt->execute([password_hash($mdp, PASSWORD_DEFAULT), $id_utilisateur]);
    }
}
?>
