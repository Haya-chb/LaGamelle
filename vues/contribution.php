<?php
//session_start();
include("../controleurs/recetteControleur.php");

//if (!isset($_SESSION['id_utilisateur'])) {
   // header('Location: v-connexion.php');
    //exit;
//} 
?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/contribution.css">
    

    <link rel="apple-touch-icon" sizes="180x180" href="../assets/images/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="../assets/images/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon/favicon-16x16.png">
    <link rel="manifest" href="../assets/images/favicon/site.webmanifest">

    <title>Proposition de recette | La Gamelle</title>
</head>

<body>

        <main>

            <section>

            <h1>Proposez-nous une recette !</h1>
            <p>Vous avez une recette maison que votre compagnon adore ? <br>
                Partagez-la avec nous !
                <br><br>
                Qu'il s'agisse de biscuits pour chiens, de friandises pour chats ou de repas faits main, nous adorons
                découvrir vos idées gourmandes.
            </p>

        </section>


        <section>


            <form action="contribution.php" method="POST" class="flexColumn border">
                <div class="progress-container flexRow">
                    <div class="step-number border">Etape 1</div>
                    <div class="step-number border">Etape 2</div>
                    <div class="step-number border">Etape 3</div>
                </div>

                <fieldset id="etape1" class="flexColumn">
                    <div><label for="nom">Nom de la recette :</label>
                        <br>
                        <input type="text" id="nom" name="nom" required class="border inputTexte">
                    </div>

                    <div class="formSpace">
                        <label for="categorie">Catégorie :</label><br>
                        <select name="categorie" id="categorie" class="border">
                            <option value="snack">Choisir une catégorie</option>
                            <option value="snack">Snack</option>
                            <option value="plat">Plat</option>
                            <option value="dessert">Dessert</option>
                        </select>
                    </div>

                    <div class="formSpace">
                        <label for="animal">Cette recette est destiné à :</label>
                        <br>
                        <select name="animal" id="animal" class="border">
                            <option value="">Choisir un animal</option>
                            <option value="chat">Chat</option>
                            <option value="chien">Chien</option>
                        </select>
                    </div>

                    <div class="formSpace">
                        <label for="niveau">Niveau de difficulté :</label><br>
                        <select name="niveau" id="niveau" class="border">
                            <option value="">Sélectionner ...</option>
                            <option value="1">Facile</option>
                            <option value="2">Moyen</option>
                            <option value="3">Difficile</option>
                        </select>
                    </div>

                    <div class="formSpace">
                        <label for="temps">Temps de préparation (en minutes) :</label><br>
                        <input type="number" id="temps" name="temps" placeholder="Ex: 15" required>
                    </div>

                </fieldset>


                <fieldset aria-describedby="ingredientTexte" id="etape2">
                    <legend>Ingrédients :</legend>

                    <button type="button" id="afficherIngredient">Sélectionner des ingrédients</button>
                    <button type="button" id="masquerIngredient"> Masquer les ingrédients </button>

                    <section id='ingredient'>

                        <p id="ingredientTexte">Sélectionnez un ou plusieurs ingrédients</p>

                        <?php


                        foreach ($afficher as $row) {
                            echo '<div>
    <input type="checkbox" id="' . $row["nom_ingredient"] . '" name="' . $row["id_ingredient"] . '"> 
    <label for="' . $row["nom_ingredient"] . '">' . $row["nom_ingredient"] . '</label>
</div>';
                        }
                        ;

                        ?>

                    </section>

                    <p>Votre ingrédient ne s'y trouve pas. Ajouter le !</p>

                    <button type="button" id="buttonAjouter">Ajouter un ingredient</button>

                    <section id="sectionAjouter">

                    </section>

                    <section id="ingredientQuantite">

                    </section>


                </fieldset>




                <fieldset id="etape3">

                    <div>
                        <label for="recette">Étapes de la recette :</label><br>
                        <textarea name="recette" id="recette" rows="15" cols="55"></textarea>
                    </div>

                </fieldset>



                <div>
                    <input type="button" name="action" id="prevBtn" value="Précédent" class="button">

                    <input type="button" name="action" id="nextBtn" value="Continuer" class="button">

                    <input type="submit" name="action" class="button" value="Envoyer ma recette">
                </div>



            </form>

            </section>

        </main>

    


    <script src="../assets/js/gsap.min.js"></script>
    <script src="../assets/js/script.js"></script>
    <script src="../assets/js/contribution.js"></script>
    <script src="../assets/js/inscription.js"></script>
</body>

</html>