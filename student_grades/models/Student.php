<?php
declare(strict_types=1);

class Student
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }


    public function findAll(): array
    {
        $sql = "SELECT * FROM students ORDER BY id ASC";
        return $this->pdo
            ->query($sql)
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findOneById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM students WHERE id = :id"
        );

        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ?: null;
    }


    public function addStudent(array $student): bool
    {
        $sql = 
        "INSERT INTO students 
        (nom, prenom, email, note, matiere, appreciation)
        VALUES 
        (:nom, :prenom, :email, :note, :matiere, :appreciation)
        ";

        return $this->run($sql, $this->prepareData($student));
    }

    public function updateStudent(int $id, array $student): bool
    {
        $sql = 
        "UPDATE students 
        SET nom = :nom, prenom = :prenom, email = :email, note = :note, matiere = :matiere, appreciation = :appreciation
        WHERE id = :id
        ";

        $params = $this->prepareData($student);
        $params['id'] = $id;

        return $this->run($sql, $params);
    }

    public function deleteStudent(int $id): bool
    {
        return $this->run(
            "DELETE FROM students WHERE id = :id",
            ['id' => $id]
        );
    }


    public function isEmailUnique(string $email, ?int $ignoreId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM students WHERE email = :email";
        $params = ['email' => $email];

        if ($ignoreId !== null) {
            $sql .= " AND id != :id";
            $params['id'] = $ignoreId;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return (int)$stmt->fetchColumn() === 0;
    }

    public function getAverage(): float
    {
        $stmt = $this->pdo->query(
            "SELECT AVG(note) FROM students WHERE note IS NOT NULL"
        );

        return round((float)$stmt->fetchColumn(), 2);
    }


    private function run(string $sql, array $params): bool
    {
        $stmt = $this->pdo->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue(
                ':' . $key,
                $value,
                is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR
            );
        }

        return $stmt->execute();
    }

    private function prepareData(array $data): array
    {
        return [
            'nom'          => $data['nom'],
            'prenom'       => $data['prenom'],
            'email'        => $data['email'],
            'note'         => $data['note'] ?? null,
            'matiere'      => $data['matiere'],
            'appreciation' => $data['appreciation']
        ];
    }
}
