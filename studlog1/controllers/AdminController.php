<?php
class AdminController {

    public function index() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        require_once __DIR__ . "/../config/connexion_base.php";
        require_once __DIR__ . "/../models/User.php";
        require_once __DIR__ . "/../models/Logement.php";
        require_once __DIR__ . "/../models/Reservation.php";
        $bdd = $GLOBALS['bdd'];

        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header("Location: ../login.html");
            exit;
        }

        $userModel        = new User($bdd);
        $logementModel    = new Logement($bdd);
        $reservationModel = new Reservation($bdd);

        if (isset($_GET['delete_user'])) {
            $userModel->delete(intval($_GET['delete_user']));
            header("Location: ../public/dashboard_admin.php");
            exit;
        }

        if (isset($_GET['delete_logement'])) {
            $id = intval($_GET['delete_logement']);
            $req1 = $bdd->prepare("DELETE FROM messages WHERE logement_id=?");
            $req1->execute(array($id));
            $req2 = $bdd->prepare("DELETE FROM reservations WHERE id_logement=?");
            $req2->execute(array($id));
            $req3 = $bdd->prepare("DELETE FROM logements WHERE id=?");
            $req3->execute(array($id));
            header("Location: ../public/dashboard_admin.php");
            exit;
        }

        if (isset($_GET['delete_reservation'])) {
            $id = intval($_GET['delete_reservation']);
            $req = $bdd->prepare("DELETE FROM reservations WHERE id=?");
            $req->execute(array($id));
            header("Location: ../public/dashboard_admin.php");
            exit;
        }

        $nb_etudiants    = $userModel->countByRole('etudiant');
        $nb_locateurs    = $userModel->countByRole('locateur');
        $nb_logements    = $logementModel->countAll();
        $nb_reservations = $reservationModel->countAll();
        $top_logements   = $logementModel->topReserves(5);
        $reserv_mois     = $reservationModel->countParMois();
        $users           = $userModel->getAll();

        $reponse = $bdd->query("SELECT logements.*, users.nom as nom_locateur FROM logements JOIN users ON logements.user_id = users.id ORDER BY logements.id DESC");
        $logements = $reponse->fetchAll();

        $reponse2 = $bdd->query("SELECT r.*, CONCAT(u.nom,' ',u.prenom) as nom_etudiant, l.titre as titre_logement FROM reservations r JOIN users u ON r.id_etudiant = u.id JOIN logements l ON r.id_logement = l.id ORDER BY r.date_visite DESC");
        $reservations = $reponse2->fetchAll();

        include __DIR__ . "/../views/dashboard_admin_view.php";
    }
}
?>