<?php
class Livreur extends Config
{
    // Récupérer tous les livreurs
    public function allLivreurs()
    {
        $sql = $this->con()->query('SELECT * FROM livreurs');
        $data = $sql->fetchAll(\PDO::FETCH_ASSOC);

        if (empty($data)) {
            echo json_encode([
                'message' => 'Aucun livreur trouvé !'
            ]);
        } else {
            return json_encode($data);
        }
    }
    // Affichage livraison 
public function afficher_livraison($id)
{
    $sql = $this->con()->prepare("SELECT livraison.id,livreurs.nom,livreurs.prenom,commande_user.id as id_cmd,
    commande_user.statut,livraison.date_lv FROM livraison JOIN livreurs JOIN commande_user 
    ON livreurs.id=livraison.id_liv AND commande_user.id=livraison.id_cmd WHERE id_liv = ?");
    $sql->execute([$id]);
    if ($sql->rowCount() > 0) {
        echo json_encode($sql->fetch(PDO::FETCH_ASSOC));
    } else {
        echo json_encode(['message' => "Livreur non trouvé"]);
    }
}
public function creation_compte($nom_u, $prenom_u, $email_u, $psw)
{
    // Vérifier si les paramètres ne sont pas vides
    if (empty($nom_u) || empty($prenom_u) || empty($email_u) || empty($psw)) {
        return ['status' => 400, 'message' => "Erreur ! Aucun paramètre ne doit rester vide"];
    }

    // Nettoyage des données
    $nom_u = htmlspecialchars(trim($nom_u));
    $prenom_u = htmlspecialchars(trim($prenom_u));
    $email_u = htmlspecialchars(trim($email_u));
    $psw = htmlspecialchars(trim($psw));

    // Vérifier la longueur du mot de passe
    if (strlen($psw) < 8) {
        return ['status' => 400, 'message' => "Le mot de passe doit avoir au moins 8 caractères"];
    }

    $hashedPsw = sha1($psw);

    // Vérifier si l'email existe déjà dans les trois tables
    $checkSql = $this->con()->prepare("
        SELECT COUNT(*) FROM (
            SELECT email FROM utilisateurs WHERE email = ?
            UNION ALL
            SELECT email FROM livreurs WHERE email = ?
            UNION ALL
            SELECT email FROM livreurs WHERE email = ?
        ) AS all_emails
    ");
    $checkSql->execute([$email_u, $email_u, $email_u]);

    if ($checkSql->fetchColumn() > 0) {
        return ['status' => 400, 'message' => "Erreur ! L'email est déjà utilisé."];
    }

    // Insertion dans la table livreurs
    $sql = $this->con()->prepare('INSERT INTO livreurs (nom, prenom, email, mot_de_passe, cree_le) VALUES (?, ?, ?, ?, NOW())');
    $sql->execute([$nom_u, $prenom_u, $email_u, $hashedPsw]);

    // Récupérer l'ID du livreur créé
    $sql = $this->con()->prepare('SELECT id FROM livreurs WHERE email = ?');
    $sql->execute([$email_u]);
    $dt = $sql->fetch();

    if ($dt) {
        // Ajouter le rôle
        $sq = $this->con()->prepare('INSERT INTO roles(id_livreur, designation) VALUES (?, ?)');
        $sq->execute([$dt['id'], "livreur"]);

        return ['status' => 200, 'message' => "Compte créé avec succès"];
    } else {
        return ['status' => 500, 'message' => "Une erreur serveur vient de se produire"];
    }
}



    // Modifier livreur
public function modifier_livreur($id, $nom, $prenom, $email)
{
    // Vérifier que les champs requis ne sont pas vides
    if (empty($id) || empty($nom) || empty($prenom) || empty($email)) {
        return ['status' => 400, 'message' => "Erreur ! Tous les champs sont requis."];
    }

    // Nettoyage des entrées
    $id = (int) htmlspecialchars(trim($id));
    $nom = htmlspecialchars(trim($nom));
    $prenom = htmlspecialchars(trim($prenom));
    $email = htmlspecialchars(trim($email));

    try {
        // Vérifier si le livreur existe
        $verifLivreur = $this->con()->prepare("SELECT id FROM livreurs WHERE id = ?");
        $verifLivreur->execute([$id]);

        if ($verifLivreur->rowCount() === 0) {
            return ['status' => 404, 'message' => "Erreur ! Livreur introuvable."];
        }

        // Vérifier si l'email est déjà utilisé par un autre utilisateur (dans toutes les tables)
        $checkEmail = $this->con()->prepare("
            SELECT COUNT(*) FROM (
                SELECT email, id, 'utilisateurs' AS source FROM utilisateurs
                UNION ALL
                SELECT email, id, 'administrateurs' AS source FROM administrateurs
                UNION ALL
                SELECT email, id, 'livreurs' AS source FROM livreurs
            ) AS all_emails
            WHERE email = ? AND NOT (source = 'livreurs' AND id = ?)
        ");
        $checkEmail->execute([$email, $id]);

        if ($checkEmail->fetchColumn() > 0) {
            return ['status' => 400, 'message' => "Erreur ! Cet email est déjà utilisé par un autre compte."];
        }

        // Mise à jour des informations du livreur
        $sql = $this->con()->prepare("UPDATE livreurs SET nom = ?, prenom = ?, email = ? WHERE id = ?");
        $success = $sql->execute([$nom, $prenom, $email, $id]);

        if ($success) {
            return ['status' => 200, 'message' => "Livreur mis à jour avec succès"];
        } else {
            return ['status' => 500, 'message' => "Erreur lors de la mise à jour des informations"];
        }
    } catch (PDOException $e) {
        return ['status' => 500, 'message' => "Erreur serveur : " . $e->getMessage()];
    }
}


public function connexion_livreur($email, $psw)
{
    if (empty($email) || empty($psw)) {
        return ['success' => false, 'error' => "Tous les champs sont obligatoires"];
    }

    $email = htmlspecialchars(trim($email));
    $psw = htmlspecialchars(trim($psw));
    $hashedPsw = sha1($psw);

    try {
        // Vérifier si le livreur existe
        $sql = $this->con()->prepare("SELECT id, nom, prenom, email FROM livreurs WHERE email = ? AND mot_de_passe = ?");
        $sql->execute([$email, $hashedPsw]);

        if ($sql->rowCount() > 0) {
            $user = $sql->fetch(PDO::FETCH_ASSOC);

            // Récupérer les rôles du livreur
            $sqlRole = $this->con()->prepare("SELECT designation FROM roles WHERE id_livreur = ?");
            $sqlRole->execute([$user['id']]);
            $roles = $sqlRole->fetchAll(PDO::FETCH_COLUMN);

            if (!empty($roles)) {
                // Générer un token simple (⚠ JWT recommandé en production)
                $token = sha1(uniqid($user['id'], true));

                return [
                    'success' => true,
                    'user' => [
                        'id'     => $user['id'],
                        'nom'    => $user['nom'],
                        'prenom' => $user['prenom'],
                        'email'  => $user['email'],
                        'roles'  => $roles // ✅ Retourner les rôles
                    ],
                    'token' => $token
                ];
            } else {
                return ['success' => false, 'error' => "Aucun rôle attribué à ce livreur"];
            }
        } else {
            return ['success' => false, 'error' => "Email ou mot de passe incorrect"];
        }
    } catch (PDOException $e) {
        return ['success' => false, 'error' => "Erreur base de données : " . $e->getMessage()];
    }
}

    // Supprimer livreur
    public function supprimer_livreur($id_livreur)
    {
        $stmt = $this->con()->prepare("DELETE FROM livreurs WHERE id = ?");
        $stmt->execute([$id_livreur]);
        echo json_encode(['message' => "Livreur supprimé avec succès"]);
    }
}
