<?php
session_start();

require_once '../controleurs/VeterinaireController.php';
$controleur = new VeterinaireController();         
$veterinaires = $controleur->getVeterinaires(); 


// =======================
// DETECTION D'UNE RECHERCHE ACTIVE
// =======================

$hasSearch =
    (!empty($_GET['name']) && trim($_GET['name']) !== '')
    || (!empty($_GET['city']) && trim($_GET['city']) !== '');
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Annuaire des vétérinaire | La Gamelle</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="../assets/css/vetSearch.css">
    <link rel="stylesheet" href="../assets/css/style.css">

    <link rel="apple-touch-icon" sizes="180x180" href="../assets/images/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="../assets/images/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon/favicon-16x16.png">
    <link rel="manifest" href="../assets/images/favicon/site.webmanifest">
</head>

<body>
    <main>

        <h1>Rechercher un vétérinaire</h1>
        <p> </p>

        
        <form method="GET" action="index.php" class="flexRow">

            <div class="flexColumn">
            <label for="name">Nom du vétérinaire</label>
            <input type="text" name="name" placeholder="Ex: Emmanuel Macron" class="searchBar border leftSearchBar"
                    value="<?= htmlspecialchars($_GET['name'] ?? '') ?>">
            </div>

            <div class="flexColumn">
                <label for="city">Ville</label>
                <input type="text" name="city" placeholder="Ex: Paris" class="searchBar border rightSearchBar"
                    value="<?= htmlspecialchars($_GET['city'] ?? '') ?>">
            </div>

            <button type="border">Rechercher</button>
        </form>


        <!-- BOUTON EFFACER LA RECHERCHE (AFFICHE UNIQUEMENT SI RECHERCHE) -->
        <?php if ($hasSearch): ?>
            <form method="GET" action="index.php" class="vet-reset-form">
                <button type="submit" class="vet-reinitialiser">
                    Effacer la recherche
                </button>
            </form>
        <?php endif; ?>

        <div class="container">
           
            <section class="cardContainer flexColumn">
                <?php foreach ($veterinaires as $vet): ?>
                    <article class="card flexColumn border" id="vet-<?= $vet['id_veterinaire'] ?>">

                        
                        
                        
                        
                            <h3><?= htmlspecialchars($vet['prenom'] . ' ' . $vet['nom']) ?></h3>
                    
                        <p>
                            <?= htmlspecialchars($vet['adresse']) ?>, <?= htmlspecialchars($vet['ville']) ?>
                        </p>
                        
                        <a href="index.php?page=veterinaires&action=show&id=<?= $vet['id_veterinaire'] ?>" class="link">Voir sa fiche</a>
                    
                </article>
                <?php endforeach; ?>
                </section>

            <!-- CARTE -->
            <div id="map"></div>
        </div>
    </main>

   
</body>

</html>