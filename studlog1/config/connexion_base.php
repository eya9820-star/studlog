<?php
try {
    $bdd = new PDO('mysql:host=localhost;dbname=studlog;charset=utf8', 'root', '');
} catch(Exception $e) {
    die('Erreur : ' . $e->getMessage());
}
$GLOBALS['bdd'] = $bdd;
?>