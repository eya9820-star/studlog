<?php
class RegisterController {

    public function index() {
        require_once __DIR__ . "/../config/connexion_base.php";
        require_once __DIR__ . "/../models/User.php";
        $bdd = $GLOBALS['bdd'];

        $reponse  = $bdd->query("SELECT id, nom, ville FROM faculte ORDER BY ville, nom");
        $facultes = $reponse->fetchAll();

        $message      = "";
        $message_type = "";

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom      = $_POST['nom'];
            $prenom   = $_POST['prenom'];
            $email    = $_POST['email'];
            $role     = $_POST['role'];
            $password = $_POST['password'];

            if (empty($nom) || empty($prenom) || empty($email) || empty($password) || empty($role)) {
                $message      = "Veuillez remplir tous les champs !";
                $message_type = "danger";
            } else {
                $faculte_id  = null;
                $faculte_nom = null;
                $ville       = null;

                if ($role === 'etudiant' && !empty($_POST['faculte_id'])) {
                    $faculte_id = intval($_POST['faculte_id']);
                    $req = $bdd->prepare("SELECT nom, ville FROM faculte WHERE id = ?");
                    $req->execute(array($faculte_id));
                    $fac = $req->fetch();
                    if ($fac) {
                        $faculte_nom = $fac['nom'];
                        $ville       = $fac['ville'];
                    }
                }

                $userModel = new User($bdd);

                if ($userModel->emailExists($email)) {
                    $message      = "Cet email est déjà utilisé !";
                    $message_type = "danger";
                } elseif ($userModel->create($nom, $prenom, $email, $faculte_nom, $faculte_id, $ville, $password, $role)) {
                    $message      = "Inscription réussie ! Connectez-vous.";
                    $message_type = "success";
                } else {
                    $message      = "Erreur lors de l'inscription.";
                    $message_type = "danger";
                }
            }
        }

        include __DIR__ . "/../views/register_view.php";
    }
}
?>