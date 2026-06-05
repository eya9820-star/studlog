<?php
class ReservationController {

    public function reserver() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        require_once __DIR__ . "/../config/connexion_base.php";
        require_once __DIR__ . "/../models/Logement.php";
        require_once __DIR__ . "/../models/Reservation.php";
        $bdd = $GLOBALS['bdd'];

        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'etudiant') {
            header("Location: ../login.html");
            exit;
        }

        $user_id          = $_SESSION['user_id'];
        $logement_id      = intval($_GET['logement_id']);
        $logementModel    = new Logement($bdd);
        $reservationModel = new Reservation($bdd);
        $logement         = $logementModel->getById($logement_id);
        $error_message    = "";

        if (!$logement) die("Logement introuvable.");

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $date_visite  = $_POST['date_visite'];
            $heure_visite = $_POST['heure_visite'];

            if (($date_visite . " " . $heure_visite) < date("Y-m-d H:i")) {
                $error_message = "Vous ne pouvez pas réserver pour une date passée !";
            } elseif (!$reservationModel->creneauDisponible($logement_id, $date_visite, $heure_visite)) {
                $error_message = "Ce créneau est déjà réservé par un autre étudiant !";
            } else {
                $reservationModel->create($user_id, $logement_id, $date_visite, $heure_visite);
                echo "<script>alert('Demande de visite enregistrée !'); window.location='dashboard_etudiant.php';</script>";
                exit;
            }
        }

        include __DIR__ . "/../views/reserver_view.php";
    }

    public function voir() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        require_once __DIR__ . "/../config/connexion_base.php";
        require_once __DIR__ . "/../models/Reservation.php";
        $bdd = $GLOBALS['bdd'];

        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'locateur') {
            header("Location: ../login.html");
            exit;
        }

        $logement_id      = intval($_GET['logement_id']);
        $reservationModel = new Reservation($bdd);
        $reservations     = $reservationModel->getByLogement($logement_id);

        include __DIR__ . "/../views/voir_reservations_view.php";
    }
}
?>