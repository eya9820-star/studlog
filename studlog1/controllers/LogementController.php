<?php
class LogementController {

    public function dashboard() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        require_once __DIR__ . "/../config/connexion_base.php";
        require_once __DIR__ . "/../models/Logement.php";
        $bdd = $GLOBALS['bdd'];

        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'locateur') {
            header("Location: ../login.html");
            exit;
        }

        $user_id       = $_SESSION['user_id'];
        $logementModel = new Logement($bdd);

        if (isset($_GET['delete'])) {
            $logementModel->delete(intval($_GET['delete']), $user_id);
            header("Location: ../public/dashboard_locateur.php");
            exit;
        }

        if (isset($_GET['accepter'])) {
            $id_res = intval($_GET['accepter']);
            $req = $bdd->prepare("UPDATE reservations SET statut='acceptée' WHERE id=?");
            $req->execute(array($id_res));
            header("Location: ../public/dashboard_locateur.php");
            exit;
        }

        if (isset($_GET['refuser'])) {
            $id_res = intval($_GET['refuser']);
            $req = $bdd->prepare("UPDATE reservations SET statut='refusée' WHERE id=?");
            $req->execute(array($id_res));
            header("Location: ../public/dashboard_locateur.php");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply_message'])) {
            $reply       = $_POST['reply_message'];
            $etudiant_id = intval($_POST['etudiant_id']);
            $logement_id = intval($_POST['logement_id']);
            if (!empty($reply)) {
                $req = $bdd->prepare("INSERT INTO messages(sender_id, receiver_id, logement_id, message) VALUES(?, ?, ?, ?)");
                $req->execute(array($user_id, $etudiant_id, $logement_id, $reply));
            }
            header("Location: ../public/dashboard_locateur.php#logement-" . $logement_id);
            exit;
        }

        $logements = $logementModel->getByLocateur($user_id);
        include __DIR__ . "/../views/dashboard_locateur_view.php";
    }

    public function ajouter() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        require_once __DIR__ . "/../config/connexion_base.php";
        require_once __DIR__ . "/../models/Logement.php";
        $bdd = $GLOBALS['bdd'];

        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'locateur') {
            header("Location: ../login.html");
            exit;
        }

        $user_id = $_SESSION['user_id'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre       = $_POST['titre'];
            $description = $_POST['description'];
            $prix        = $_POST['prix'];
            $image       = null;

            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, array('jpg', 'jpeg', 'png', 'gif'))) {
                    $newname = uniqid() . '.' . $ext;
                    move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../images/' . $newname);
                    $image = $newname;
                }
            }

            $logementModel = new Logement($bdd);
            $logementModel->create($titre, $description, $prix, $image, $user_id);
            header("Location: ../public/dashboard_locateur.php");
            exit;
        }

        include __DIR__ . "/../views/ajouter_logement_view.php";
    }

    public function modifier() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        require_once __DIR__ . "/../config/connexion_base.php";
        require_once __DIR__ . "/../models/Logement.php";
        $bdd = $GLOBALS['bdd'];

        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'locateur') {
            header("Location: ../login.html");
            exit;
        }

        $user_id       = $_SESSION['user_id'];
        $id            = intval($_GET['id']);
        $logementModel = new Logement($bdd);
        $logement      = $logementModel->getById($id);

        if (!$logement || $logement['user_id'] != $user_id) {
            exit('Logement introuvable');
        }

        $message = "";

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre       = $_POST['titre'];
            $description = $_POST['description'];
            $prix        = $_POST['prix'];

            if (empty($titre) || empty($description) || $prix <= 0) {
                $message = "Veuillez remplir tous les champs.";
            } else {
                $logementModel->update($id, $titre, $description, $prix, $user_id);
                header("Location: ../public/dashboard_locateur.php");
                exit;
            }
        }

        include __DIR__ . "/../views/modifier_logement_view.php";
    }
}
?>