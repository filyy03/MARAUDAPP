<!-- DÉCONNEXION ADMIN - Détruit la session administrateur et redirige vers la page de connexion -->

<?php
// je démarre la session pour pouvoir la détruire
session_start();

// on vide toutes les variables de session
session_unset();

// on détruit complètement la session
session_destroy();

// rediriger vers la page de connexion
header("Location: login.php");
exit;