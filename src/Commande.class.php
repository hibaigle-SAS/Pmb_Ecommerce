<?php
class Commande extends Config
{
    // Création commande avec panier
    public function creer_commande($id_user, $panier)
    {
        if (empty($id_user) || empty($panier)) {
            return ['error' => true, 'message' => "Paramètres requis manquants"];
        }

        try {
            $this->con()->beginTransaction();

            // Vérifier si l'utilisateur existe
            $verifUser = $this->con()->prepare("SELECT id FROM utilisateurs WHERE id = ?");
            $verifUser->execute([$id_user]);
            if ($verifUser->rowCount() === 0) {
                throw new Exception("Utilisateur introuvable.");
            }

            $total_calculé = 0;
            $produits_validés = [];

            foreach ($panier as $item) {
                if (!isset($item['id_produit'], $item['quantite'], $item['prix'])) {
                    throw new Exception("Informations produit incomplètes.");
                }

                $id_produit = (int) $item['id_produit'];
                $quantite   = (int) $item['quantite'];
                $prix       = (float) $item['prix'];

                $checkProduit = $this->con()->prepare("SELECT prixVente FROM produit WHERE id = ?");
                $checkProduit->execute([$id_produit]);
                $produit = $checkProduit->fetch(PDO::FETCH_ASSOC);

                if (!$produit) {
                    throw new Exception("Produit ID $id_produit introuvable.");
                }

                if ((float)$produit['prixVente'] !== $prix) {
                    throw new Exception("Le prix du produit ID $id_produit est incorrect.");
                }

                if ($quantite <= 0) {
                    throw new Exception("Quantité invalide pour le produit ID $id_produit.");
                }

                $total_calculé += $quantite * $prix;

                $produits_validés[] = [
                    'id_produit' => $id_produit,
                    'quantite'   => $quantite
                ];
            }

            // Insertion commande
            $stmt = $this->con()->prepare("INSERT INTO commande_user (id_user, total, date_cmd, statut) VALUES (?, ?, NOW(), 'en attente')");
            $stmt->execute([$id_user, $total_calculé]);
            $id_commande = $this->con()->lastInsertId();

            // Insertion panier
            $req = $this->con()->prepare("INSERT INTO panier (id_commande, id_produit, quantite) VALUES (?, ?, ?)");
            foreach ($produits_validés as $item) {
                $req->execute([$id_commande, $item['id_produit'], $item['quantite']]);
            }

            $this->con()->commit();

            return [
                'success' => true,
                'message' => "Commande créée avec succès",
                'id_commande' => $id_commande,
                'total' => $total_calculé
            ];

        } catch (Exception $e) {
            $this->con()->rollBack();
            return ['error' => true, 'message' => "Erreur lors de la commande", 'details' => $e->getMessage()];
        }
    }

    // Historique commande utilisateur
    public function historique_commandes($id_user)
    {
        $stmt = $this->con()->prepare("SELECT commande_user.id,utilisateurs.nom,utilisateurs.prenom,commande_user.total,commande_user.statut,commande_user.date_cmd FROM commande_user JOIN utilisateurs WHERE
         commande_user.id_user=utilisateurs.id AND commande_user.id_user=? ORDER BY commande_user.date_cmd DESC");
        $stmt->execute([$id_user]);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($data)) {
            return ['error' => true, 'message' => 'Aucune information trouvée !'];
        }

        return $data;
    }
      
//validation de la livraison
public function valider_livraison($liv, $id_cmd)
{
    if (empty($liv) || empty($id_cmd)) {
        return [
            'success' => false,
            'error'   => "Erreur ! Tous les champs sont obligatoires."
        ];
    }

    $liv = trim(htmlspecialchars($liv));
    $id_cmd = trim(htmlspecialchars($id_cmd));

    try {
        // Vérifier si le livreur existe
        $sql = $this->con()->prepare('SELECT id FROM livreurs WHERE id = ?');
        $sql->execute([$liv]);
        $livreur = $sql->fetch();

        if (!$livreur) {
            return [
                'success' => false,
                'error'   => "Erreur ! Livreur non trouvé. Veuillez entrer les bons identifiants SVP..."
            ];
        }

        // Vérifier si la commande existe et est Payée
        $sq = $this->con()->prepare('SELECT id FROM commande_user WHERE id = ? AND statut="En livraison"');
        $sq->execute([$id_cmd]);
        $cmd = $sq->fetch();

        if (!$cmd) {
            return [
                'success' => false,
                'error'   => "Erreur ! Aucune commande trouvée ou non En livraison."
            ];
        }

        // Enregistrer la livraison
        $s = $this->con()->prepare('INSERT INTO livraison(id_liv, id_cmd, date_lv) VALUES (?, ?, NOW())');
        $s->execute([$livreur['id'], $cmd['id']]);

        // Mettre à jour la commande
        $sql = $this->con()->prepare('UPDATE commande_user SET statut = ? WHERE id = ?');
        $sql->execute(['Livrée', $id_cmd]);

        return [
            'success' => true,
            'message' => "La livraison a été validée avec succès."
        ];

    } catch (PDOException $e) {
        return [
            'success' => false,
            'error'   => "Erreur SQL : " . $e->getMessage()
        ];
    }
}

public function affecter_livreur($livreur_id, $commande_id)
{
    if (empty($livreur_id) || empty($commande_id)) {
        return [
            'success' => false,
            'error'   => "Erreur : Tous les champs sont obligatoires."
        ];
    }

    $livreur_id = trim(htmlspecialchars($livreur_id));
    $commande_id = trim(htmlspecialchars($commande_id));

    try {
        // Vérifier si le livreur existe et est actif
        $sql = $this->con()->prepare("SELECT id FROM livreurs WHERE id = ?");
        $sql->execute([$livreur_id]);
        $livreur = $sql->fetch();

        if (!$livreur) {
            return [
                'success' => false,
                'error'   => "Erreur : Le livreur n'existe pas ou n'est pas actif."
            ];
        }

        // Vérifier si la commande existe et est Payée
        $cmdCheck = $this->con()->prepare("SELECT id, statut FROM commande_user WHERE id = ?");
        $cmdCheck->execute([$commande_id]);
        $commande = $cmdCheck->fetch(PDO::FETCH_ASSOC);

        if (!$commande) {
            return [
                'success' => false,
                'error'   => "Erreur : Commande introuvable."
            ];
        }

        if ($commande['statut'] !== 'payée') {
            return [
                'success' => false,
                'error'   => "Erreur : Seules les commandes payées peuvent être affectées à un livreur."
            ];
        }

        // Vérifier si une livraison existe déjà pour cette commande
        $checkLivraison = $this->con()->prepare("SELECT id FROM livraison WHERE id_cmd = ?");
        $checkLivraison->execute([$commande_id]);
        if ($checkLivraison->fetch()) {
            return [
                'success' => false,
                'error'   => "Erreur : Cette commande est déjà affectée à un livreur."
            ];
        }

        // Affecter le livreur à la commande
        $insert = $this->con()->prepare("INSERT INTO livraison (id_liv, id_cmd, date_lv) VALUES (?, ?, NOW())");
        $insert->execute([$livreur_id, $commande_id]);

        // Mettre à jour le statut de la commande
        $update = $this->con()->prepare("UPDATE commande_user SET statut = 'En livraison' WHERE id = ?");
        $update->execute([$commande_id]);

        return [
            'success' => true,
            'message' => "Le livreur a été affecté à la commande avec succès."
        ];

    } catch (PDOException $e) {
        return [
            'success' => false,
            'error'   => "Erreur SQL : " . $e->getMessage()
        ];
    }
}

   //toutes les commandes
      public function toutes_cmd()
  {
    $sql = $this->con()->query('SELECT commande_user.id,utilisateurs.nom,utilisateurs.prenom,
    commande_user.total,commande_user.statut,commande_user.date_cmd FROM commande_user JOIN utilisateurs WHERE
         commande_user.id_user=utilisateurs.id  ORDER BY commande_user.date_cmd DESC');
    $data = $sql->fetchAll(\PDO::FETCH_ASSOC);
    if (empty($data)) {
      echo json_encode([
        'message' => 'Aucune information existante !'
      ]);
    } else {
      return json_encode($data);
    }
  }
      public function cmd_attente_livraison()
  {
    $sql = $this->con()->query('SELECT commande_user.id,utilisateurs.nom,utilisateurs.prenom,
    commande_user.total,commande_user.statut,commande_user.date_cmd FROM commande_user JOIN utilisateurs WHERE
        commande_user.id_user=utilisateurs.id and commande_user.statut="En livraison"  ORDER BY commande_user.date_cmd DESC');
    $data = $sql->fetchAll(\PDO::FETCH_ASSOC);
    if (empty($data)) {
      echo json_encode([
        'message' => 'Aucune information existante !'
      ]);
    } else {
      return json_encode($data);
    }
  }
   public function cmd_livrees()
  {
    $sql = $this->con()->query('SELECT commande_user.id,utilisateurs.nom,utilisateurs.prenom,
    commande_user.total,commande_user.statut,commande_user.date_cmd FROM commande_user JOIN utilisateurs WHERE
        commande_user.id_user=utilisateurs.id and commande_user.statut="Livree"  ORDER BY commande_user.date_cmd DESC');
    $data = $sql->fetchAll(\PDO::FETCH_ASSOC);
    if (empty($data)) {
      echo json_encode([
        'message' => 'Aucune information existante !'
      ]);
    } else {
      return json_encode($data);
    }
  }
 public function livreur_assigne()
  {
    $sql = $this->con()->query("SELECT 
    lv.id_cmd,
    l.nom,
    l.prenom,
    c.statut,
    lv.date_lv
FROM livreurs AS l
JOIN livraison AS lv ON l.id = lv.id_liv
JOIN commande_user AS c ON c.id = lv.id_cmd ORDER BY livraison.date_lv DESC
");
    $data = $sql->fetchAll(\PDO::FETCH_ASSOC);
    if (empty($data)) {
      echo json_encode([
        'message' => 'Aucune information existante !'
      ]);
    } else {
      return json_encode($data);
    }
  }
    public function cmd_attente()
  {
    $sql = $this->con()->query("SELECT commande_user.id,utilisateurs.nom,utilisateurs.prenom,commande_user.total,commande_user.statut,commande_user.date_cmd FROM commande_user JOIN utilisateurs WHERE
         commande_user.id_user=utilisateurs.id AND commande_user.statut='En Attente' ORDER BY commande_user.date_cmd DESC");
    $data = $sql->fetchAll(\PDO::FETCH_ASSOC);
    if (empty($data)) {
      echo json_encode([
        'message' => 'Aucune information existante !'
      ]);
    } else {
      return json_encode($data);
    }
  }

public function valider_cmd($id_cmd)
{
    if (empty($id_cmd)) {
        echo json_encode([
            'success' => false,
            'message' => "Erreur ! Aucun paramètre ne doit rester vide."
        ]);
        return;
    }

    $id_cmd = htmlspecialchars(trim($id_cmd));

    try {
        // Vérifier d'abord si la commande existe
        $check = $this->con()->prepare("SELECT statut FROM commande_user WHERE id = ?");
        $check->execute([$id_cmd]);
        $cmd = $check->fetch(PDO::FETCH_ASSOC);

        if (!$cmd) {
            echo json_encode([
                'success' => false,
                'message' => "Erreur ! Commande introuvable."
            ]);
            return;
        }

        // Vérifier le statut actuel
        if (strtolower($cmd['statut']) !== 'en attente') {
            echo json_encode([
                'success' => false,
                'message' => "Erreur ! La commande n'est plus en attente (actuellement : {$cmd['statut']})."
            ]);
            return;
        }

        // Mise à jour du statut
        $sql = $this->con()->prepare('UPDATE commande_user SET statut = ? WHERE id = ?');
        $sql->execute(['validée', $id_cmd]);

       
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => "Erreur SQL : " . $e->getMessage()
        ]);
    }
}

}
