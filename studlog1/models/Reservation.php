<?php
class Reservation {
    private $bdd;

    public function __construct($bdd) {
        $this->bdd = $bdd;
    }

    public function creneauDisponible($logement_id, $date, $heure) {
        $req = $this->bdd->prepare("SELECT id FROM reservations WHERE id_logement=? AND date_visite=? AND heure_visite=?");
        $req->execute(array($logement_id, $date, $heure));
        return $req->fetch() === false;
    }

    public function create($user_id, $logement_id, $date, $heure) {
        $req = $this->bdd->prepare("INSERT INTO reservations(id_etudiant, id_logement, date_visite, heure_visite) VALUES(?, ?, ?, ?)");
        return $req->execute(array($user_id, $logement_id, $date, $heure));
    }

    public function getByLogement($logement_id) {
        $req = $this->bdd->prepare("SELECT r.*, u.nom, u.prenom FROM reservations r JOIN users u ON r.id_etudiant = u.id WHERE r.id_logement = ? ORDER BY r.date_visite, r.heure_visite");
        $req->execute(array($logement_id));
        return $req->fetchAll();
    }

    public function countAll() {
        $reponse = $this->bdd->query("SELECT COUNT(*) FROM reservations");
        return $reponse->fetchColumn();
    }

    public function countParMois() {
        $reponse = $this->bdd->query("SELECT DATE_FORMAT(date_visite, '%Y-%m') as mois, COUNT(*) as nb FROM reservations GROUP BY mois ORDER BY mois DESC LIMIT 6");
        return $reponse->fetchAll();
    }
}
?>