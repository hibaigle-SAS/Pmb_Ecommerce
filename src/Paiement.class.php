<?php
class Paiement extends Config
{
    protected $res = null;

    protected $public_key = 'MP-SBPK-bMbLcq1AnjcU1i1$rIDcU2kv50xeAXiqEtr6mhyBt.7Z/FeW$Q9pfOE2kssy4Mf$Ky.E2o/$TrBM102HJ$UK4DAQ0DAVZRGL5DuEAdPmyG6/lhlQFN.iS$sS';
    protected $secret_key = 'MP-SBPK-VA4nZcmDlwnkeHlc6vEWp/MXlWVpV$RSUaw$c0yXZ5A4paCVuXF.Ku$$KGO7Q.$U2GvZp60COsno8yOru2y0KL$Vy6q1fyYPjwD2Bz7aEbYWf17qO3ryCjr0';
    protected $apiUrl = "https://marchand.maishapay.online/api/payment/rest/vers1.0/merchant";

    // =========================== TRANSACTIONS COMMANDES ===========================
    public function save_commande_trasanct($id_commande, $montant, $telephone, $nom_user, $type_chanel, $provider_transc, $walletID)
    {
        return $this->process_payment_commande($id_commande, $montant, $telephone, $nom_user, $type_chanel, $provider_transc, $walletID);
    }

    // =========================== MÉTHODE PRIVÉE ===========================
    private function process_payment_commande($id_commande, $montant, $telephone, $nom_user, $type_chanel, $provider_transc, $walletID)
    {
        $transactionReference = "CMD-" . $id_commande . "-" . rand();

        try {
            // 1️⃣ Vérifier la commande
            $sqlCmd = $this->con()->prepare("SELECT statut, total FROM commande_user WHERE id = ?");
            $sqlCmd->execute([$id_commande]);
            $commande = $sqlCmd->fetch(PDO::FETCH_ASSOC);

            if (!$commande) {
                return json_encode([
                    "status" => 400,
                    "message" => "Commande non trouvée."
                ]);
            }
            if ($commande['statut'] !== 'en attente') {
                return json_encode([
                    "status" => 400,
                    "message" => "Paiement déjà effectué ou commande non valide."
                ]);
            }

            // 2️⃣ Vérifier produits et stock
            $sqlProd = $this->con()->prepare("
                SELECT p.id_produit, p.quantite, pr.quantite AS stock_disponible, pr.prixAchat
                FROM panier p
                JOIN produit pr ON pr.id = p.id_produit
                WHERE p.id_commande = ?
            ");
            $sqlProd->execute([$id_commande]);
            $produitsCmd = $sqlProd->fetchAll(PDO::FETCH_ASSOC);

            if (empty($produitsCmd)) {
                return json_encode([
                    "status" => 400,
                    "message" => "Aucun produit associé à cette commande."
                ]);
            }

            // 3️⃣ Vérifier montant total
            $total = floatval($commande['total']);
            if (floatval($montant) != $total) {
                return json_encode([
                    "status" => 400,
                    "message" => "Le montant saisi ($montant) ne correspond pas au montant total de la commande ($total)."
                ]);
            }

            // 4️⃣ Vérifier stock
            foreach ($produitsCmd as $item) {
                if ($item['quantite'] > $item['stock_disponible']) {
                    return json_encode([
                        "status" => 400,
                        "message" => "Stock insuffisant pour le produit ID {$item['id_produit']}."
                    ]);
                }
            }

            // 5️⃣ Préparer payload API MaishaPay
            $payload = json_encode([
                "gatewayMode" => 0,
                "publicApiKey" => $this->public_key,
                "secretApiKey" => $this->secret_key,
                "transactionReference" => $transactionReference,
                "amount" => $montant,
                "currency" => "CDF",
                "customerFullName" => $nom_user,
                "customerPhoneNumber" => $telephone,
                "chanel" => $type_chanel,
                "provider" => $provider_transc,
                "walletID" => $walletID
            ]);

            // 6️⃣ Envoi CURL
            $ch = curl_init($this->apiUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Content-Length: ' . strlen($payload)
            ]);

            $response = curl_exec($ch);
            if (curl_errno($ch)) {
                throw new Exception(curl_error($ch));
            }
            curl_close($ch);

            $result = json_decode($response, true);

            if (!isset($result) || is_null($result)) {
                return json_encode([
                    "status" => 400,
                    "message" => "Erreur système ! Veuillez réessayer plus tard..."
                ]);
            }

            // 7️⃣ Vérification statut API
            if (isset($result['status']) && $result['status'] == 200) {
                $this->con()->beginTransaction();

                // Décrémenter stock
                foreach ($produitsCmd as $item) {
                    $updateStock = $this->con()->prepare("UPDATE produit SET quantite = quantite - ? WHERE id = ?");
                    $updateStock->execute([$item['quantite'], $item['id_produit']]);
                }

                // Marquer commande comme payée
                $updateCmd = $this->con()->prepare("UPDATE commande_user SET statut = 'payée' WHERE id = ?");
                $updateCmd->execute([$id_commande]);

                // Enregistrer le paiement
                $save = $this->con()->prepare("
                    INSERT INTO paiements (id_commande, reference, telephone, montant, methode, statut, date_creation)
                    VALUES (?, ?, ?, ?, ?, ?, NOW())
                ");
                $save->execute([$id_commande, $transactionReference, $telephone, $montant, 'maishapay', 'payée']);

                $this->con()->commit();

                return json_encode([
                    "status" => 200,
                    "message" => "Paiement validé avec succès.",
                    "id_commande" => $id_commande,
                    "montant" => $montant,
                    "reference" => $transactionReference,
                    "maishapay" => $result
                ]);
            } else {
                return json_encode([
                    "status" => 400,
                    "message" => $result['description'] ?? "Paiement en attente de confirmation.",
                    "maishapay" => $result
                ]);
            }

        } catch (Exception $e) {
            if ($this->con()->inTransaction()) $this->con()->rollBack();
            return json_encode([
                "status" => 400,
                "message" => $e->getMessage(),
                "file" => __FILE__,
                "line" => __LINE__
            ]);
        }
    }
}
