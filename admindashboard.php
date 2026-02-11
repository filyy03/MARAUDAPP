<!-- DASHBOARD ADMIN Maraud'App pour la gestion des maraudes, dons, bénévoles, stocks, accessible uniquement aux administrateurs connectés -->
<?php
// je démarre la session
session_start();

// -- ON VERIFIE QUE L'ADMIN S'EST BIEN AUTHENTIFIE -- //

if (!isset($_SESSION['admin_logged'])) {
    // si il est non connecté, on redirige vers login
    header("Location: login.php");
    exit;
}

// on récupere le role (admin ou demo)
$role = $_SESSION['admin_role'] ?? 'demo';

// on se connecte a la base de données associée
include 'includes/config.php';


// -- GESTION DES ACTIONS SUR LES DONS -- //

if (isset($_GET['action'], $_GET['id']) && $role !== 'demo') {
    $id = intval($_GET['id']); // on sécurise l'ID
    $action = $_GET['action'];
    
    // je définis le statut du don selon l'action
    $statut = '';
    if ($action === 'valider') {
        $statut = 'valide';
    } elseif ($action === 'refuser') {
        $statut = 'refuse';
    } elseif ($action === 'en_attente') {
        $statut = 'en_attente';
    }
    
    // si le statut est valide, on execute la requête sécurisée
    if (!empty($statut)) {
        $stmt = mysqli_prepare($link, "UPDATE dons SET statut=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "si", $statut, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    
    // redirection pour éviter le rafraîchissement du GET
    header("Location: admindashboard.php");
    exit;
}


// -- GESTION DES ACTIONS SUR LES STOCKS -- //

if (isset($_GET['action_stock'], $_GET['id']) && $role !== 'demo') {
    $stock_id = intval($_GET['id']); // on sécurise l'ID
    $action = $_GET['action_stock'];
    
    if ($action === 'supprimer') {
        // pour supprimer le stock 
        $stmt = mysqli_prepare($link, "DELETE FROM stocks WHERE id=?");
        mysqli_stmt_bind_param($stmt, "i", $stock_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    
    if ($action === 'modifier') {
        // pour modifier l'état et la priorité 
        $stmt = mysqli_prepare($link, "UPDATE stocks SET etat='Bon', priorite='ok' WHERE id=?");
        mysqli_stmt_bind_param($stmt, "i", $stock_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    
    // redirection pour éviter le rafraîchissement
    header("Location: admindashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Maraud'App</title>
    
    <!-- favicon -->
    <link rel="icon" type="image/image/svg+xml" href="includes/images/favicon.svg">
    
    <!-- styles CSS -->
    <link rel="stylesheet" href="includes/css/header.css">
    <link rel="stylesheet" href="includes/css/dashboard.css">
    <link rel="stylesheet" href="includes/css/footer.css">
</head>

<body>

<?php include 'includes/headeradmin.php'; ?>


<!-- // BANNIERE MODE DEMONSTRATION // -->

<?php if($_SESSION['admin_role'] === 'demo'): ?>
    <div class="demo-banner" style="background: #fffae6; color: #333; padding: 10px; text-align: center; border: 1px solid #f0e68c; margin-top: 100px">
        ⚠️ Mode démonstration — aucune donnée réelle n'est modifiée
    </div>
<?php endif; ?>

<main>
    <div class="dashboard-container">
        
        <!-- hero du dashboard -->
        <h1>Dashboard Admin - Maraud'App</h1>
        <p class="dashboard-intro">
            Bienvenue sur votre tableau de bord. Ici, vous pouvez gérer les dons, les bénévoles et les stocks.
        </p>


<!-- // SECTION DONS // -->

<section class="dashboard-section">
    <h2>Gestion des Dons</h2>
    <div class="table-responsive">
        <table class="dashboard-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Téléphone</th>
                    <th>Catégorie</th>
                    <th>Type</th>
                    <th>Quantité</th>
                    <th>Message</th>
                    <th>Statut</th>
                    <th>Priorité</th>
                    <th>Modifications</th>
                </tr>
            </thead>
            <tbody>

<?php
// colonnes de la base de données à afficher
$colonnes = ['id', 'nom_donateur', 'telephone', 'categorie', 'type_don', 'quantite', 'message', 'statut', 'priorite'];

// récupération de tous les dons
$sql = "SELECT * FROM dons ORDER BY created_at DESC";
$result = mysqli_query($link, $sql);

// affichage de chaque don
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    
    // boucle automatique sur toutes les colonnes
    foreach ($colonnes as $col) {
        $valeur = htmlspecialchars($row[$col] ?? '');
        
        // badge pour le statut et la priorité
        if ($col === 'statut' || $col === 'priorite') {
            echo "<td><span class='badge badge-{$valeur}'>{$valeur}</span></td>";
        } else {
            echo "<td>{$valeur}</td>";
        }
    }
    
    // cellule du tableau pour les actions
    echo "<td class='actions'><div class='actions-buttons'>";
    
    if ($role === 'demo') {
        // en mode démo : aucun bouton actif
        echo "<button disabled class='btn btn-edit' title='Mode démo — action désactivée'>Modifier</button>";
    } else {
        // boutons en fonction du role
        switch ($row['statut'] ?? '') {
            case 'en_attente':
                echo "<a href='admindashboard.php?action=valider&id={$row['id']}' class='btn btn-valide'>Valider</a> ";
                echo "<a href='admindashboard.php?action=refuser&id={$row['id']}' class='btn btn-refuse'>Refuser</a>";
                break;
            case 'valide':
                echo "<a href='admindashboard.php?action=refuser&id={$row['id']}' class='btn btn-refuse'>Refuser</a> ";
                echo "<a href='admindashboard.php?action=en_attente&id={$row['id']}' class='btn btn-attente'>Attente</a>";
                break;
            case 'refuse':
                echo "<a href='admindashboard.php?action=valider&id={$row['id']}' class='btn btn-valide'>Valider</a> ";
                echo "<a href='admindashboard.php?action=en_attente&id={$row['id']}' class='btn btn-attente'>Attente</a>";
                break;
            default:
                // aucun bouton si le statut est inconnu
                break;
        }
    }

    echo "</div></td></tr>";
}
?>

            </tbody>
        </table>
    </div>
</section>


        <!-- // SECTION BÉNÉVOLES // -->

        <section class="dashboard-section">
            <h2>Gestion des Bénévoles</h2>
            <div class="table-responsive">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Contact</th>
                            <th>Date dispo</th>
                            <th>Rôle</th>
                            <th>Message</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // récupération de tous les bénévoles
                        $sql2 = "SELECT * FROM benevoles ORDER BY created_at DESC";
                        $result2 = mysqli_query($link, $sql2);
                        
                        // affichage de chaque bénévole
                        while ($row = mysqli_fetch_assoc($result2)) {
                            echo "<tr>
                                <td>{$row['id']}</td>
                                <td>" . htmlspecialchars($row['nom']) . "</td>
                                <td>" . htmlspecialchars($row['contact']) . "</td>
                                <td>" . htmlspecialchars($row['date_dispo']) . "</td>
                                <td>" . htmlspecialchars($row['role']) . "</td>
                                <td>" . htmlspecialchars($row['message']) . "</td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </section>


        <!-- // SECTION STOCKS // -->

        <section class="dashboard-section">
            <h2>Gestion des Stocks</h2>
            <div class="table-responsive">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Catégorie</th>
                            <th>Type</th>
                            <th>Taille</th>
                            <th>Quantité</th>
                            <th>État</th>
                            <th>Priorité</th>
                            <th>Localisation</th>
                            <th>Note</th>
                            <th>Modifications</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // récupération de tous les stocks
                        $sql3 = "SELECT * FROM stocks ORDER BY created_at DESC";
                        $result3 = mysqli_query($link, $sql3);

                        // affichage de chaque stock
                        while ($row = mysqli_fetch_assoc($result3)) {

                            // on définit les couleurs de l'état
                            $etatColor = match($row['etat']) {
                                'Bon' => '#2ecc71',
                                'Moyen' => '#f1c40f',
                                'Usé' => '#e74c3c',
                                default => '#999'
                            };

                            // on définit les couleurs de la priorité
                            $prioriteColor = match($row['priorite']) {
                                'urgent' => '#e74c3c',
                                'important' => '#f39c12',
                                'ok' => '#3498db',
                                default => '#999'
                            };

                          echo "<tr>
                            <td>{$row['id']}</td>
                            <td>" . htmlspecialchars($row['categorie'] ?? '') . "</td>
                            <td>" . htmlspecialchars($row['type_article'] ?? '') . "</td>
                            <td>" . htmlspecialchars($row['taille'] ?? '') . "</td>
                            <td>{$row['quantite']}</td>
                            <td><span class='badge' style='background-color: {$etatColor};'>" . htmlspecialchars($row['etat'] ?? '') . "</span></td>
                            <td><span class='badge' style='background-color: {$prioriteColor};'>" . htmlspecialchars($row['priorite'] ?? '') . "</span></td>
                            <td>" . htmlspecialchars($row['localisation'] ?? '') . "</td>
                            <td>" . htmlspecialchars($row['note'] ?? '') . "</td>
                            <td>";


                            // boutons d'action selon le statut de l'admin connecte
                            if ($role === 'demo') {
                                echo "<button disabled class='btn btn-delete' title='Mode démo'>Supprimer</button>";
                            } else {
                                echo "<a href='admindashboard.php?action_stock=supprimer&id={$row['id']}' class='btn btn-delete' onclick='return confirm(\"Supprimer cet article ?\")'>Supprimer</a>";
                            }

                            echo "  </td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </section>
        
    </div>
</main>


<!-- footer -->
<?php include 'includes/footer.php'; ?>

</body>
</html>