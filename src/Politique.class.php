<?php
class Politique extends Config
{
    public function ajouter($titre, $contenu)
    {
        $stmt = $this->con()->prepare("INSERT INTO politique_confidentialite (titre, contenu) VALUES (?, ?)");
        echo $stmt->execute([$titre, $contenu])
            ? json_encode(['message' => "Politique ajoutée"])
            : json_encode(['message' => "Erreur d'ajout"]);
    }

    public function modifier($id, $titre, $contenu)
    {
        $stmt = $this->con()->prepare("UPDATE politique_confidentialite SET titre = ?, contenu = ? WHERE id = ?");
        echo $stmt->execute([$titre, $contenu, $id])
            ? json_encode(['message' => "Politique modifiée"])
            : json_encode(['message' => "Erreur de modification"]);
    }

    public function supprimer($id)
    {
        $stmt = $this->con()->prepare("DELETE FROM politique_confidentialite WHERE id = ?");
        echo $stmt->execute([$id])
            ? json_encode(['message' => "Politique supprimée"])
            : json_encode(['message' => "Erreur de suppression"]);
    }

    public function liste()
    {
        $stmt = $this->con()->query("SELECT * FROM politique_confidentialite");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    }
}
