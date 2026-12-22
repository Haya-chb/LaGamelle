<?php
require_once __DIR__ . '/../modeles/Veterinaire.php';

class VeterinaireController
{
    // Liste des vétérinaires + recherche
    public function getVeterinaires(): array
    {
        $nom   = $_GET['name'] ?? null;
        $ville = $_GET['city'] ?? null;
        
       return Veterinaire::getAll($nom, $ville);
    }

    // Fiche d'un vétérinaire
    public function show(): void
    {
        if (!isset($_GET['id'])) {
            header('Location: index.php?page=veterinaires&action=index');
            exit;
        }

        $id = (int) $_GET['id'];

        $vet = Veterinaire::find($id);

        if (!$vet) {
            die('Vétérinaire introuvable');
        };

        $recettesAssociees = Veterinaire::getRecettes($id);

        require __DIR__ . '/../vues/show.php';
    }
}

?>