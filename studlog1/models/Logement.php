<?php
class Logement {
    private $bdd;

    public function __construct($bdd) {
        $this->bdd = $bdd;
    }

    public function getAll() {
        $reponse = $this->bdd->query("SELECT * FROM logements ORDER BY id DESC");
        return $reponse->fetchAll();
    }

    public function getByLocateur($user_id) {
        $req = $this->bdd->prepare("SELECT * FROM logements WHERE user_id = ?");
        $req->execute(array($user_id));
        return $req->fetchAll();
    }

    public function getById($id) {
        $req = $this->bdd->prepare("SELECT * FROM logements WHERE id = ?");
        $req->execute(array($id));
        return $req->fetch();
    }

    public function search($q) {
        if (is_numeric($q)) {
            $prix = floatval($q);
            $like = "%$q%";
            $req = $this->bdd->prepare("SELECT * FROM logements WHERE prix <= ? OR titre LIKE ? OR description LIKE ? ORDER BY prix ASC");
            $req->execute(array($prix, $like, $like));
        } else {
            $like = "%$q%";
            $req = $this->bdd->prepare("SELECT * FROM logements WHERE titre LIKE ? OR description LIKE ? ORDER BY id DESC");
            $req->execute(array($like, $like));
        }
        return $req->fetchAll();
    }

    public function create($titre, $description, $prix, $image, $user_id) {
        $req = $this->bdd->prepare("INSERT INTO logements(titre, description, prix, image, user_id) VALUES(?, ?, ?, ?, ?)");
        return $req->execute(array($titre, $description, $prix, $image, $user_id));
    }

    public function update($id, $titre, $description, $prix, $user_id) {
        $req = $this->bdd->prepare("UPDATE logements SET titre=?, description=?, prix=? WHERE id=? AND user_id=?");
        return $req->execute(array($titre, $description, $prix, $id, $user_id));
    }

    public function delete($id, $user_id) {
        $req1 = $this->bdd->prepare("DELETE FROM messages WHERE logement_id=?");
        $req1->execute(array($id));
        $req2 = $this->bdd->prepare("DELETE FROM reservations WHERE id_logement=?");
        $req2->execute(array($id));
        $req3 = $this->bdd->prepare("DELETE FROM logements WHERE id=? AND user_id=?");
        $req3->execute(array($id, $user_id));
    }

    public function countAll() {
        $reponse = $this->bdd->query("SELECT COUNT(*) FROM logements");
        return $reponse->fetchColumn();
    }

    public function topReserves($limit = 5) {
        $limit = (int)$limit;
        $reponse = $this->bdd->query("SELECT l.titre, COUNT(r.id) as nb FROM logements l LEFT JOIN reservations r ON r.id_logement = l.id GROUP BY l.id, l.titre ORDER BY nb DESC LIMIT $limit");
        return $reponse->fetchAll();
    }
}
?>