<!-- TRAITEMENT FORMULAIRE CONTACT - validation des champs, envoi d'email, gestion des messages de retour et redirection -->

<?php
// je démarre la session
session_start();


if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    // si l'utilisatuer accède direct sans formulaire, on le redirige vers l'accueil
    header("Location: index.php");
    exit;
}


// -- FONCTION DE NETTOYAGE DES DONNÉES -- //

function clean($data) {
    // on supprime les espaces et échappe les caractères spéciaux
    return htmlspecialchars(trim($data));
}


// -- RÉCUPÉRATION ET NETTOYAGE DES DONNÉES -- // 

$prenom  = clean($_POST["prenom"] ?? "");
$nom     = clean($_POST["nom"] ?? "");
$email   = filter_var($_POST["email"] ?? "", FILTER_VALIDATE_EMAIL);
$message = clean($_POST["message"] ?? "");


// -- VALIDATION DES CHAMPS -- //

if (!$prenom || !$nom || !$email || !$message) {
    // Si un champ est vide ou invalide
    $_SESSION['error'] = "Veuillez remplir correctement tous les champs.";
    header("Location: contact.php");
    exit;
}


// -- PRÉPARATION DU MAIL -- //

// destinataire
$to = "fily.toure054@gmail.com";

// sujet de l'email
$subject = "Nouveau message depuis Maraud'App";

// corps du message
$body = "Nouveau message reçu via le formulaire de contact :\n\n"
      . "Prénom : $prenom\n"
      . "Nom : $nom\n"
      . "Email : $email\n\n"
      . "Message :\n"
      . "---\n"
      . "$message\n"
      . "---\n\n"
      . "Envoyé depuis Maraud'App";

// en-tête de l'email
$headers = "From: contact@maraudapp.fr\r\n"
         . "Reply-To: $email\r\n"
         . "Content-Type: text/plain; charset=UTF-8\r\n"
         . "X-Mailer: PHP/" . phpversion();


// --  ENVOI DE L'EMAIL -- //

if (mail($to, $subject, $body, $headers)) {
    // succès
    $_SESSION['success'] = "Votre message a bien été envoyé ! Nous vous répondrons rapidement.";
} else {
    // echec
    $_SESSION['error'] = "Une erreur est survenue lors de l'envoi. Veuillez réessayer plus tard.";
    
}


// -- REDIRECTION VERS CONTACT.PHP -- //

header("Location: contact.php");
exit;