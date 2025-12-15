<?php
declare(strict_types=1);

class FilmController {
    private Film $model;

    public function __construct()
    {
        $this->model = new Film();
    }

    public function list(): void
    {
        $films = $this->model->getAll();
        $moyenne = $this->model->averageRating();
        require __DIR__ . '/../views/movies/liste.php';
    }

    public function detail(): void
    {
        $filmId = (int)($_GET['id'] ?? 0);
        if ($filmId <= 0) header('Location: index.php');

        $film = $this->model->getById($filmId);
        if (!$film) header('Location: index.php');

        require __DIR__ . '/../views/movies/show.php';
    }

    public function ajouter(): void
    {
        $erreurs = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre = trim($_POST['titre'] ?? '');
            $realisateur = trim($_POST['realisateur'] ?? '');
            $annee = (int)($_POST['annee'] ?? 0);
            $categorie = $_POST['genre'] ?? ''; // champ du formulaire
            $note = $_POST['note'] ?? null;
            $duree = $_POST['duree'] ?? null;

            // validations
            if(strlen($titre) < 1 || strlen($titre) > 200) $erreurs[] = "Titre incorrect";
            if(strlen($realisateur) < 2 || strlen($realisateur) > 150) $erreurs[] = "Réalisateur incorrect";
            $anneeMax = (int)date('Y') + 2;
            if($annee < 1888 || $annee > $anneeMax) $erreurs[] = "Année incorrecte";
            if(!$this->model->isCategoryValid($categorie)) $erreurs[] = "Catégorie invalide";
            if($note !== null && ($note < 0 || $note > 10)) $erreurs[] = "Note doit être entre 0 et 10";
            if($duree !== null && $duree <= 0) $erreurs[] = "Durée incorrecte";

            if(empty($erreurs)) {
                // Envoi corrigé au model : 'genre' au lieu de 'categorie'
                $this->model->add([
                    'titre' => $titre,
                    'realisateur' => $realisateur,
                    'annee' => $annee,
                    'genre' => $categorie,
                    'note' => $note,
                    'duree' => $duree
                ]);
                header('Location: index.php');
                exit;
            }
        }
        require __DIR__ . '/../views/movies/form.php';
    }

    public function modifier(): void
    {
        $filmId = (int)($_GET['id'] ?? 0);
        if ($filmId <= 0) header('Location: index.php');

        $film = $this->model->getById($filmId);
        if (!$film) header('Location: index.php');

        $erreurs = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre = trim($_POST['titre'] ?? '');
            $realisateur = trim($_POST['realisateur'] ?? '');
            $annee = (int)($_POST['annee'] ?? 0);
            $categorie = $_POST['genre'] ?? '';
            $note = $_POST['note'] ?? null;
            $duree = $_POST['duree'] ?? null;

            // validations
            if(strlen($titre) < 1 || strlen($titre) > 200) $erreurs[] = "Titre incorrect";
            if(strlen($realisateur) < 2 || strlen($realisateur) > 150) $erreurs[] = "Réalisateur incorrect";
            $anneeMax = (int)date('Y') + 2;
            if($annee < 1888 || $annee > $anneeMax) $erreurs[] = "Année incorrecte";
            if(!$this->model->isCategoryValid($categorie)) $erreurs[] = "Catégorie invalide";
            if($note !== null && ($note < 0 || $note > 10)) $erreurs[] = "Note doit être entre 0 et 10";
            if($duree !== null && $duree <= 0) $erreurs[] = "Durée incorrecte";

            if(empty($erreurs)) {
                // Envoi corrigé au model : 'genre' au lieu de 'categorie'
                $this->model->update($filmId, [
                    'titre' => $titre,
                    'realisateur' => $realisateur,
                    'annee' => $annee,
                    'genre' => $categorie,
                    'note' => $note,
                    'duree' => $duree
                ]);
                header('Location: index.php');
                exit;
            }
        }
        require __DIR__ . '/../views/movies/form.php';
    }

    public function supprimer(): void
    {
        $filmId = (int)($_GET['id'] ?? 0);
        if($filmId > 0) $this->model->delete($filmId);
        header('Location: index.php');
    }
}
