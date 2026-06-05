<?php
class EtudiantController {

    public function index() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        require_once __DIR__ . "/../config/connexion_base.php";
        require_once __DIR__ . "/../models/User.php";
        require_once __DIR__ . "/../models/Logement.php";
        $bdd = $GLOBALS['bdd'];

        if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "etudiant") {
            header("Location: ../login.html");
            exit;
        }

        $user_id = $_SESSION['user_id'];

        // MODIFIER PROFIL
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_profil') {
            $faculte = $_POST['faculte'];
            $nom     = $_POST['nom'];
            $prenom  = $_POST['prenom'];
            $req = $bdd->prepare("UPDATE users SET faculte=?, nom=?, prenom=? WHERE id=?");
            $req->execute(array($faculte, $nom, $prenom, $user_id));
            $_SESSION['nom']    = $nom;
            $_SESSION['prenom'] = $prenom;
            header("Location: ../public/dashboard_etudiant.php?profil=ok");
            exit;
        }

        // ENVOYER UN MESSAGE
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'], $_POST['logement_id'], $_POST['locateur_id'])) {
            $message     = $_POST['message'];
            $logement_id = intval($_POST['logement_id']);
            $locateur_id = intval($_POST['locateur_id']);
            if (!empty($message)) {
                $req = $bdd->prepare("INSERT INTO messages(sender_id, receiver_id, logement_id, message) VALUES(?, ?, ?, ?)");
                $req->execute(array($user_id, $locateur_id, $logement_id, $message));
            }
            header("Location: ../public/dashboard_etudiant.php#logement-" . $logement_id);
            exit;
        }

        // Infos etudiant
        $req = $bdd->prepare("SELECT * FROM users WHERE id=?");
        $req->execute(array($user_id));
        $etudiant = $req->fetch();

        // Reservations
        $req_res = $bdd->prepare("
            SELECT r.*, l.titre as titre_logement
            FROM reservations r
            JOIN logements l ON r.id_logement = l.id
            WHERE r.id_etudiant = ?
            ORDER BY r.date_visite DESC
        ");
        $req_res->execute(array($user_id));
        $mes_reservations = $req_res->fetchAll();

        // Recherche logements
        $q = isset($_GET['q']) ? trim($_GET['q']) : '';

        if (!empty($q)) {
            if (is_numeric($q)) {
                $prix = floatval($q);
                $like = "%$q%";
                $req_log = $bdd->prepare("
                    SELECT logements.*, users.nom AS nom_locateur,
                           users.prenom AS prenom_locateur, users.id AS id_locateur
                    FROM logements
                    JOIN users ON logements.user_id = users.id
                    WHERE logements.prix <= ? OR logements.titre LIKE ? OR logements.description LIKE ?
                    ORDER BY logements.prix ASC
                ");
                $req_log->execute(array($prix, $like, $like));
            } else {
                $like = "%$q%";
                $req_log = $bdd->prepare("
                    SELECT logements.*, users.nom AS nom_locateur,
                           users.prenom AS prenom_locateur, users.id AS id_locateur
                    FROM logements
                    JOIN users ON logements.user_id = users.id
                    WHERE logements.titre LIKE ? OR logements.description LIKE ?
                    ORDER BY logements.id DESC
                ");
                $req_log->execute(array($like, $like));
            }
            $logements = $req_log->fetchAll();
        } else {
            $reponse = $bdd->query("
                SELECT logements.*, users.nom AS nom_locateur,
                       users.prenom AS prenom_locateur, users.id AS id_locateur
                FROM logements
                JOIN users ON logements.user_id = users.id
                ORDER BY logements.id DESC
            ");
            $logements = $reponse->fetchAll();
        }

        include __DIR__ . "/../views/dashboard_etudiant_view.php";
    }
}
?>
