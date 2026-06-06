<?php
class Utilisateurs extends Config
{
  public function allUser()
  {
    $sql = $this->con()->query('SELECT * FROM utilisateurs');
    $data = $sql->fetchAll(\PDO::FETCH_ASSOC);
    if (empty($data)) {
      echo json_encode([
        'message' => 'Aucune information existante !'
      ]);
    } else {
      return json_encode($data);
    }
  }
 public function historique()
  {
    $sql = $this->con()->query('SELECT * FROM historiques');
    $data = $sql->fetchAll(\PDO::FETCH_ASSOC);
    if (empty($data)) {
      echo json_encode([
        'message' => 'Aucune information existante !'
      ]);
    } else {
      return json_encode($data);
    }
  }
public function creation_compte($nom_u, $prenom_u, $email_u, $phone_u, $psw)
{
    if (empty($nom_u) || empty($prenom_u) || empty($email_u) || empty($phone_u) || empty($psw)) {
        return ['status' => 400, 'message' => "Erreur ! Aucun paramètre ne doit rester vide"];
    }

    $nom_u = htmlspecialchars(trim($nom_u));
    $prenom_u = htmlspecialchars(trim($prenom_u));
    $email_u = htmlspecialchars(trim($email_u));
    $phone_u = htmlspecialchars(trim($phone_u));
    $psw = htmlspecialchars(trim($psw));

    if (strlen($psw) < 8) {
        return ['status' => 400, 'message' => "Le mot de passe doit avoir au moins 8 caractères"];
    }

    $hashedPsw = sha1($psw);

    // Vérifier email
    $checkSql = $this->con()->prepare("
        SELECT COUNT(*) FROM (
            SELECT email FROM utilisateurs WHERE email = ?
            UNION ALL
            SELECT email FROM administrateurs WHERE email = ?
            UNION ALL
            SELECT email FROM livreurs WHERE email = ?
        ) AS all_emails
    ");
    $checkSql->execute([$email_u, $email_u, $email_u]);
    if ($checkSql->fetchColumn() > 0) {
        return ['message' => "Erreur ! L'email est déjà utilisé."];
    }

    // Vérifier téléphone
    $checkPhone = $this->con()->prepare("SELECT COUNT(*) FROM utilisateurs WHERE telephone = ?");
    $checkPhone->execute([$phone_u]);
    if ($checkPhone->fetchColumn() > 0) {
        return ['message' => "Erreur ! Le numéro de téléphone est déjà utilisé."];
    }

    // Insertion
    $sql = $this->con()->prepare('INSERT INTO utilisateurs (nom, prenom, email, telephone, mot_de_passe, date) VALUES (?, ?, ?, ?, ?, NOW())');
    $sql->execute([$nom_u, $prenom_u, $email_u, $phone_u, $hashedPsw]);

    $sql = $this->con()->prepare('SELECT id FROM utilisateurs WHERE email = ?');
    $sql->execute([$email_u]);
    $dt = $sql->fetch();

    if ($dt) {
        $designation = "client";
        // Historique
        $action  = "creation_compte";
        $details = "Compte client créé : $nom_u $prenom_u, email: $email_u, téléphone: $phone_u";
        $log = $this->con()->prepare("INSERT INTO historiques (id_utilisateur, action, details) VALUES (?, ?, ?)");
        $log->execute([$dt['id'], $action, $details]);

        // Role
        $sq = $this->con()->prepare('INSERT INTO roles(id_client, designation) VALUES (?, ?)');
        $sq->execute([$dt['id'], $designation]);

        return ['message' => "Compte créé avec succès"];
    } else {
        return ['message' => "Une erreur serveur vient de se produire"];
    }
}

public function connexion_utilisateur($email, $psw)
{
    if (empty($email) || empty($psw)) {
        return ['success' => false, 'error' => "Tous les champs sont obligatoires"];
    }

    $email = htmlspecialchars(trim($email));
    $psw = htmlspecialchars(trim($psw));
    $hashedPsw = sha1($psw);

    try {
        // 1️⃣ Vérification dans la table utilisateurs (client)
        $sql = $this->con()->prepare("SELECT id, nom, prenom, email FROM utilisateurs WHERE email = ? AND mot_de_passe = ?");
        $sql->execute([$email, $hashedPsw]);
        if ($sql->rowCount() > 0) {
            $user = $sql->fetch(PDO::FETCH_ASSOC);

            // Récupérer le rôle client
            $sqlRole = $this->con()->prepare("SELECT designation FROM roles WHERE id_client = ?");
            $sqlRole->execute([$user['id']]);
            $roles = $sqlRole->fetchAll(PDO::FETCH_COLUMN);

            $token = sha1(uniqid($user['id'], true));

            return [
                'success' => true,
                'role' => 'client',
                'user' => [
                    'id' => $user['id'],
                    'nom' => $user['nom'],
                    'prenom' => $user['prenom'],
                    'email' => $user['email'],
                    'roles' => $roles
                ],
                'token' => $token
            ];
        }

        // 2️⃣ Vérification dans la table livreurs
        $sql = $this->con()->prepare("SELECT id, nom, prenom, email FROM livreurs WHERE email = ? AND mot_de_passe = ?");
        $sql->execute([$email, $hashedPsw]);
        if ($sql->rowCount() > 0) {
            $user = $sql->fetch(PDO::FETCH_ASSOC);

            // Récupérer le rôle livreur
            $sqlRole = $this->con()->prepare("SELECT designation FROM roles WHERE id_livreur = ?");
            $sqlRole->execute([$user['id']]);
            $roles = $sqlRole->fetchAll(PDO::FETCH_COLUMN);

            $token = sha1(uniqid($user['id'], true));

            return [
                'success' => true,
                'role' => 'livreur',
                'user' => [
                    'id' => $user['id'],
                    'nom' => $user['nom'],
                    'prenom' => $user['prenom'],
                    'email' => $user['email'],
                    'roles' => $roles
                ],
                'token' => $token
            ];
        }

        // Si aucun utilisateur ni livreur trouvé
        return ['success' => false, 'error' => "Email ou mot de passe incorrect"];
    } catch (PDOException $e) {
        return ['success' => false, 'error' => "Erreur base de données : " . $e->getMessage()];
    }
}

public function reinitialisation_mot_de_passe($email, $new_psw)
{
    if (!empty($email) && !empty($new_psw)) {
        if (strlen($new_psw) < 8) {
            echo json_encode(['message' => "Le mot de passe doit avoir au moins 8 caractères"]);
            return;
        }
                $verif_email = $this->con()->prepare('SELECT * FROM utilisateurs WHERE email= ? ');
                $verif_email->execute(array($email));
                if ($verif_email->rowCount() === 1) {
        $email = htmlspecialchars(trim($email));
        $new_psw = sha1(htmlspecialchars(trim($new_psw)));

        $sql = $this->con()->prepare("UPDATE utilisateurs SET mot_de_passe = ? WHERE email = ?");
        $sql->execute([$new_psw, $email]);
                }else{
                    echo json_encode([
                'message' => "Cet email n'existe pas."
            ]);
                }
    } else {
        echo json_encode(['message' => "Champs requis manquants"]);
    }
}
// Affichage du profil utilisateur
public function afficher_profil($id)
{
    $sql = $this->con()->prepare("SELECT id, nom, prenom, email, telephone FROM utilisateurs WHERE id = ?");
    $sql->execute([$id]);
    if ($sql->rowCount() > 0) {
        echo json_encode($sql->fetch(PDO::FETCH_ASSOC));
    } else {
        echo json_encode(['message' => "Utilisateur non trouvé"]);
    }
}

// // Modification du profil
// public function modifier_profil($id, $nom, $prenom, $email, $phone)
// {
//     if (!empty($id) && !empty($nom) && !empty($prenom) && !empty($email) && !empty($phone)) {
//         $sql = $this->con()->prepare("UPDATE utilisateurs SET nom = ?, prenom = ?, email = ?, telephone = ? WHERE id = ?");
//         if ($sql->execute([$nom, $prenom, $email, $phone, $id])) {
//             echo json_encode(['message' => "Profil mis à jour avec succès"]);
//         } else {
//             echo json_encode(['message' => "Erreur lors de la mise à jour"]);
//         }
//     } else {
//         echo json_encode(['message' => "Tous les champs sont requis"]);
//     }
// }
public function modifier_profil($id, $nom, $prenom, $email, $phone)
{
    // 1️⃣ Vérification des champs obligatoires
    if (empty($id) || empty($nom) || empty($prenom) || empty($email) || empty($phone)) {
        return ['status' => 400, 'message' => "Erreur ! Tous les champs sont requis."];
    }

    // 2️⃣ Nettoyage des données
    $id = (int) htmlspecialchars(trim($id));
    $nom = htmlspecialchars(trim($nom));
    $prenom = htmlspecialchars(trim($prenom));
    $email = htmlspecialchars(trim($email));
    $phone = htmlspecialchars(trim($phone));

    try {
        // 3️⃣ Vérifier si l'utilisateur existe
        $verifUser = $this->con()->prepare("SELECT id FROM utilisateurs WHERE id = ?");
        $verifUser->execute([$id]);

        if ($verifUser->rowCount() === 0) {
            return ['message' => "Erreur ! Utilisateur introuvable."];
        }

        // 4️⃣ Vérifier si l'email est déjà utilisé par un autre compte (toutes tables confondues)
        $checkEmail = $this->con()->prepare("
            SELECT COUNT(*) FROM (
                SELECT email, id, 'utilisateurs' AS source FROM utilisateurs
                UNION ALL
                SELECT email, id, 'administrateurs' AS source FROM administrateurs
                UNION ALL
                SELECT email, id, 'livreurs' AS source FROM livreurs
            ) AS all_emails
            WHERE email = ? AND NOT (source = 'utilisateurs' AND id = ?)
        ");
        $checkEmail->execute([$email, $id]);

        if ($checkEmail->fetchColumn() > 0) {
            return ['message' => "Erreur ! Cet email est déjà utilisé par un autre compte."];
        }

        // 5️⃣ Vérifier si le téléphone est déjà utilisé par un autre utilisateur
        $checkPhone = $this->con()->prepare("SELECT COUNT(*) FROM utilisateurs WHERE telephone = ? AND id != ?");
        $checkPhone->execute([$phone, $id]);

        if ($checkPhone->fetchColumn() > 0) {
            return [ 'message' => "Erreur ! Ce numéro de téléphone est déjà utilisé."];
        }

        // 6️⃣ Mise à jour du profil utilisateur
        $update = $this->con()->prepare("
            UPDATE utilisateurs 
            SET nom = ?, prenom = ?, email = ?, telephone = ? 
            WHERE id = ?
        ");
        $success = $update->execute([$nom, $prenom, $email, $phone, $id]);

        if ($success) {
            // 7️⃣ Historique de modification
            $action  = "modification_profil";
            $details = "Profil modifié : $nom $prenom, email: $email, téléphone: $phone";
            $log = $this->con()->prepare("INSERT INTO historiques (id_utilisateur, action, details) VALUES (?, ?, ?)");
            $log->execute([$id, $action, $details]);

            return ['message' => "Profil mis à jour avec succès"];
        } else {
            return ['message' => "Erreur lors de la mise à jour du profil"];
        }
    } catch (PDOException $e) {
        return ['message' => "Erreur serveur : " . $e->getMessage()];
    }
}

public function changement_mot_de_passe($id, $ancien_psw, $nouveau_psw)
{
    if (empty($id) || empty($ancien_psw) || empty($nouveau_psw)) {
        return ['success' => false, 'message' => "Tous les champs sont obligatoires"];
    }

    if (strlen($nouveau_psw) < 8) {
        return ['success' => false, 'message' => "Le nouveau mot de passe doit contenir au moins 8 caractères"];
    }

    $ancien_psw = sha1(htmlspecialchars(trim($ancien_psw)));
    $nouveau_psw = sha1(htmlspecialchars(trim($nouveau_psw)));

    try {
        // 1️⃣ Vérification dans la table utilisateurs
        $sql = $this->con()->prepare("SELECT id FROM utilisateurs WHERE id = ? AND mot_de_passe = ?");
        $sql->execute([$id, $ancien_psw]);

        if ($sql->rowCount() > 0) {
            $update = $this->con()->prepare("UPDATE utilisateurs SET mot_de_passe = ? WHERE id = ?");
            if ($update->execute([$nouveau_psw, $id])) {
                return ['success' => true, 'message' => "Mot de passe modifié avec succès (client)"];
            } else {
                return ['success' => false, 'message' => "Erreur lors de la mise à jour du mot de passe (client)"];
            }
        }

        // 2️⃣ Vérification dans la table livreurs
        $sql = $this->con()->prepare("SELECT id FROM livreurs WHERE id = ? AND mot_de_passe = ?");
        $sql->execute([$id, $ancien_psw]);

        if ($sql->rowCount() > 0) {
            $update = $this->con()->prepare("UPDATE livreurs SET mot_de_passe = ? WHERE id = ?");
            if ($update->execute([$nouveau_psw, $id])) {
                return ['success' => true, 'message' => "Mot de passe modifié avec succès (livreur)"];
            } else {
                return ['success' => false, 'message' => "Erreur lors de la mise à jour du mot de passe (livreur)"];
            }
        }

        // ❌ Aucun compte trouvé
        return ['success' => false, 'message' => "Ancien mot de passe incorrect ou compte introuvable"];

    } catch (PDOException $e) {
        return ['success' => false, 'message' => "Erreur base de données : " . $e->getMessage()];
    }
}

}
