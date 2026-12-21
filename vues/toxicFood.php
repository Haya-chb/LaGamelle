<?php
session_start();
include('../controleurs/recetteControleur.php');
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aliments toxiques | La Gamelle</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/toxicFood.css">
   

    <link rel="apple-touch-icon" sizes="180x180" href="../assets/images/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="../assets/images/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon/favicon-16x16.png">
    <link rel="manifest" href="../assets/images/favicon/site.webmanifest">
</head>

<body>
    <main>
        
        <section>
            <h1>Les aliments toxiques</h1>
            <p class="intro">
                Ce qui est bon pour vous peut rendre votre chien ou votre chat malade. Cherchez un aliment, ou filtrez par animal, pour savoir ce qu'il ne doit jamais manger.
            </p>

           

       
           
            <form id="filters" class="flexRow">

            <div class="flexColumn">
                <label for="search">Rechercher un aliment</label>
                <input type="text" name="search" id="search" class="searchBar border">
            </div>
               
            <fieldset class="flexRow">
                <legend>Animal</legend>
                <div class="radio border">
                    <input type="radio" id='all' name ="species" checked value="all"class="buttonRadio">
                        <label for = "all" class="labelRadio">Tous<label> 
                </div>
                    
                <div class="radio border">
                    <input type="radio" id='cat' name ="species" value="cat" class="buttonRadio">
                        <label for = "cat" class="labelRadio">Chat<label> 
                </div>

                <div class="radio border">
                    <input type="radio" id='dog' name ="species" value="dog" class="buttonRadio">
                        <label for = "dog" class="labelRadio">Chien</label> 
                </div>

            </fieldset>
                
                <div class="flexColumn">
                    <label for ="type">Type d'aliment</label>
                    <select name="type" id="type-filter" class="select border">
                        <option value="all">Tous les types</option>
                        <option value="fruit">Fruit</option>
                        <option value="sucre">Sucré</option>
                        <option value="boisson">Boisson</option>
                        <option value="legume">Légume</option>
                        <option value="viande">Viande</option>
                        <option value="laitage">Laitage</option>
                        <option value="poisson">Poisson</option>
                        <option value="oeuf">Œuf</option>
                        <option value="autre">Autre</option>
                    </select> 
                </div>


                <button type="button" id="resetButton" class="resetButton">Réinitialiser les filtres</button>
            </form>

    </section>
    <section class="ingredient-container flexRow">

   
        <?php foreach ($dangereux as $food): ?>
        
        

        <div class="card-white border">

        <div class="badge <?= $food['species'] === 'chat' ? 'badge-chat' : 'badge-chien' ?>">
        <img src="../assets/images/<?= $food['species'] === 'chat' ? 'icon-chat.svg' : 'icon-chien.svg' ?>">
        </div>

        
        <img src="../<?= htmlspecialchars($food['image']) ?>" alt="<?= htmlspecialchars($food['name']) ?>">
        

        <h2><?= htmlspecialchars($food['name']) ?></h2>
        <p>En savoir plus</p>
                            
       
         <p class="info"><?= htmlspecialchars($food['description']) ?></p>
        
                        
        </div>

         <?php endforeach; ?>
           


        </section>
    </main>



    
</body>

</html>