<?php
class LoginController {

    public function index() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        require_once __DIR__ . "/../config/connexion_base.php";
        require_once __DIR__ . "/../models/User.php";
        $bdd = $GLOBALS['bdd'];

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: ../login.html");
            exit;
        }

        $email    = $_POST['email'];
        $password = $_POST['password'];

        $userModel = new User($bdd);
        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role']    = $user['role'];
            $_SESSION['nom']     = $user['nom'];

            if ($user['role'] === 'admin') {
                header("Location: ../public/dashboard_admin.php");
            } elseif ($user['role'] === 'locateur') {
                header("Location: ../public/dashboard_locateur.php");
            } else {
                header("Location: ../public/dashboard_etudiant.php");
            }
            exit;
        }

        $error = "Email ou mot de passe incorrect.";
        include __DIR__ . "/../views/login_error_view.php";
    }
}
?>