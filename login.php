<!-- PAGE DE CONNEXION ADMIN - Connexion à l'espace admin -->

<?php
// je démarre la session
session_start();

// on se connecte a la base de données associée
include 'includes/config.php';

// on prépare les variables pour les messages
$error = '';


// -- TRAITEMENT DU FORMULAIRE -- // 

if (isset($_POST['submit'])) {
    // on récupère et on nettoie les données
    $email = trim($_POST['email']);
    $motdepasse = $_POST['password'];

    // on vérifie que les champs ne sont pas vides
    if (!empty($email) && !empty($motdepasse)) {
        
        // on recherche l'utilisateur par email
        $sql = "SELECT * FROM admins WHERE email = ?";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        if ($user) {

            // CAS 1 admin réel avec mot de passe hashé =====
            if ($user['role'] === 'admin' && password_verify($motdepasse, $user['password'])) {
                // confirmation d'authentification réussie
                $_SESSION['admin_logged'] = true;
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_email'] = $user['email'];
                $_SESSION['admin_role'] = $user['role'];
                
                // redirection vers le dashboard
                header("Location: admindashboard.php");
                exit;
            }

            // CAS 2 compte demo (mot de passe pas hashé) =====
            elseif ($user['role'] === 'demo' && $motdepasse === $user['password']) {
                // confirmation d'authentification réussie au mode demo
                $_SESSION['admin_logged'] = true;
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_email'] = $user['email'];
                $_SESSION['admin_role'] = $user['role'];
                
                // redirection vers le dashboard
                header("Location: admindashboard.php");
                exit;
            }

            // CAS 3 mot de passe incorrect =====
            else {
                $error = "Mot de passe incorrect.";
            }
        } 

        //CAS 4 adresse mail non trouvé =====
        else {
            $error = "Email incorrect.";
        }

        // on ferme le statement
        mysqli_stmt_close($stmt);
    } 
    //CAS 5 Champs vides =====
    else {
        $error = "Veuillez remplir tous les champs.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin - Maraud'App</title>
    
    <!-- favicon -->
    <link rel="icon" type="image/svg+xml" href="includes/images/favicon.svg">
    
    <!-- styles CSS -->
    <link rel="stylesheet" href="includes/css/header.css">
    <link rel="stylesheet" href="includes/css/pages-principales.css">
    <link rel="stylesheet" href="includes/css/forms.css">
    <link rel="stylesheet" href="includes/css/footer.css">
    
    <!-- icônes boxicons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>

<body>

<?php include 'includes/header.php'; ?>

<main>
    

    <!-- // SECTION INTRODUCTION // -->

    <div class="intro">
        <h1>Espace Admin</h1>
        <p>
            Entrez vos identifiants pour accéder à votre tableau de bord et gérer 
            les dons, bénévoles et stocks. Seuls les administrateurs autorisés peuvent se connecter.
        </p>
    </div>
    

    <!-- // FORMULAIRE DE CONNEXION // -->

    <div class="form-container">
        <h2>Connexion</h2>

        <form method="post" action="" class="login-form">
            
            <!-- champ email -->
            <div class="form-group">
                <label for="email">Email<span class="required">*</span></label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    required
                    autocomplete="email"
                    placeholder="admin@maraudapp.fr"
                >
            </div>

            <!-- champ mot de passe -->
            <div class="form-group">
                <label for="password">Mot de passe<span class="required">*</span></label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                >
            </div>

            <!-- message d'erreur -->
            <?php if (!empty($error)): ?>
                <p style="color: red; font-weight: 600; margin-bottom: 15px; text-align: center;">
                    <?php echo htmlspecialchars($error); ?>
                </p>
            <?php endif; ?>

            <!-- bouton de soumission -->
            <div class="form-actions">
                <button type="submit" name="submit" class="btn btn-primary btn-block">
                    Se connecter
                </button>
            </div>
            
        </form>
    </div>

</main>

<!-- footer -->
<?php include 'includes/footer.php'; ?>

</body>
</html>