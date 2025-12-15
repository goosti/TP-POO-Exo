<?php
declare(strict_types=1);

class Film {
    private PDO $connexion;
    private array $categories = ['Action','Comédie','Drame','Science-Fiction','Horreur','Thriller','Romance','Documentaire'];

    public function __construct()
    {
        $this->connexion = Database::getInstance()->getConnection();
    }

    public function getAll(): array
    {
        $query = $this->connexion->query("SELECT * FROM movies ORDER BY titre ASC");
        return $query->fetchAll();
    }

    public function getById(int $filmId): ?array
    {
        $query = $this->connexion->prepare("SELECT * FROM movies WHERE id = :id");
        $query->bindValue(':id', $filmId, PDO::PARAM_INT);
        $query->execute();
        $film = $query->fetch();
        return $film ?: null;
    }

    public function add(array $data): bool
    {
        $query = $this->connexion->prepare(
            "INSERT INTO movies (titre, realisateur, annee, genre, note, duree)
            VALUES (:titre, :realisateur, :annee, :genre, :note, :duree)
        ");
        $query->bindValue(':titre', $data['titre'], PDO::PARAM_STR);
        $query->bindValue(':realisateur', $data['realisateur'], PDO::PARAM_STR);
        $query->bindValue(':annee', $data['annee'], PDO::PARAM_INT);
        $query->bindValue(':genre', $data['genre'], PDO::PARAM_STR);
        $query->bindValue(':note', $data['note'] ?? null, PDO::PARAM_STR);
        $query->bindValue(':duree', $data['duree'] ?? null, PDO::PARAM_INT);
        return $query->execute();
    }

    public function update(int $filmId, array $data): bool
    {
        $query = $this->connexion->prepare(
            "UPDATE movies
            SET titre = :titre,
                realisateur = :realisateur,
                annee = :annee,
                genre = :genre,
                note = :note,
                duree = :duree
            WHERE id = :id
        ");
        $query->bindValue(':titre', $data['titre'], PDO::PARAM_STR);
        $query->bindValue(':realisateur', $data['realisateur'], PDO::PARAM_STR);
        $query->bindValue(':annee', $data['annee'], PDO::PARAM_INT);
        $query->bindValue(':genre', $data['genre'], PDO::PARAM_STR);
        $query->bindValue(':note', $data['note'] ?? null, PDO::PARAM_STR);
        $query->bindValue(':duree', $data['duree'] ?? null, PDO::PARAM_INT);
        $query->bindValue(':id', $filmId, PDO::PARAM_INT);
        return $query->execute();
    }

    public function delete(int $filmId): bool
    {
        $query = $this->connexion->prepare("DELETE FROM movies WHERE id = :id");
        $query->bindValue(':id', $filmId, PDO::PARAM_INT);
        return $query->execute();
    }

    public function averageRating(): float
    {
        $query = $this->connexion->query("SELECT AVG(note) AS moyenne FROM movies WHERE note IS NOT NULL");
        $result = $query->fetch();
        return round((float)($result['moyenne'] ?? 0), 1);
    }

    public function isCategoryValid(string $categorie): bool
    {
        return in_array($categorie, $this->categories);
    }
}
