<?php
class User {
    private $bdd;

    public function __construct($bdd) {
        $this->bdd = $bdd;
    }

    public function findByEmail($email) {
        $req = $this->bdd->prepare("SELECT * FROM users WHERE email = ?");
        $req->execute(array($email));
        return $req->fetch();
    }

    public function emailExists($email) {
        $req = $this->bdd->prepare("SELECT id FROM users WHERE email = ?");
        $req->execute(array($email));
        return $req->fetch() !== false;
    }

    public function create($nom, $prenom, $email, $faculte, $faculte_id, $ville, $password, $role) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $req = $this->bdd->prepare("INSERT INTO users(nom, prenom, email, faculte, faculte_id, ville, password, role) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        return $req->execute(array($nom, $prenom, $email, $faculte, $faculte_id, $ville, $hash, $role));
    }

    public function countByRole($role) {
        $req = $this->bdd->prepare("SELECT COUNT(*) FROM users WHERE role = ?");
        $req->execute(array($role));
        return $req->fetchColumn();
    }

    public function getAll() {
        $reponse = $this->bdd->query("SELECT * FROM users ORDER BY role, nom");
        return $reponse->fetchAll();
    }

    public function delete($id) {
        $req = $this->bdd->prepare("DELETE FROM users WHERE id = ?");
        $req->execute(array($id));
    }
}
?>