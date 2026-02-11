<!-- fichier pour se connecter à la base de données et gérer les actions et les requêtes des autres fichiers -->

<?php

$hostname = "mysql-.alwaysdata.net";
$username = "";
$password = "";
$database = "_maraudapp";

$link = mysqli_connect($hostname,$username,$password,$database);
if (mysqli_connect_errno()) {
    throw new RuntimeException('mysqli connection error: ' . mysqli_connect_error());
}
