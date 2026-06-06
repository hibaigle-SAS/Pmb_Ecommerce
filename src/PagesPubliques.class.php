<?php
class PagesPubliques extends Config
{
    public function get_page($slug)
    {
        $stmt = $this->con()->prepare("SELECT * FROM pages_publiques WHERE slug = ?");
        $stmt->execute([$slug]);
        $page = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($page) {
            echo json_encode($page);
        } else {
            echo json_encode(['message' => "Page non trouvée"]);
        }
    }

    public function liste_pages()
    {
        $stmt = $this->con()->query("SELECT * FROM pages_publiques");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    }
}
