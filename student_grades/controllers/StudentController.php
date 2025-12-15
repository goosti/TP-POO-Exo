<?php
declare(strict_types=1);

class StudentController
{
    private Student $model;

    public function __construct()
    {
        $this->model = new Student();
    }

public function index()
{
    $students = $this->model->findAll();
    $average  = $this->model->getAverage();

    require __DIR__ . '/../views/students/liste.php';
}


    public function show(): void
    {
        $studentId = $this->getIdFromRequest();
        if ($studentId === null) {
            $this->redirectHome();
        }

        $student = $this->model->findOneById($studentId);
        if (!$student) {
            $this->redirectHome();
        }

        require __DIR__ . '/../views/students/show.php';
    }

    public function create(): void
    {
        $errors = [];
        $data = [];

        if ($this->isFormSubmitted()) {
            $data = $this->sanitizeForm();
            $errors = $this->validateForm($data);

            if (empty($errors)) {
                $this->model->addStudent($data);
                $this->redirectHome();
            }
        }

        require __DIR__ . '/../views/students/form.php';
    }

    public function edit(): void
    {
        $studentId = $this->getIdFromRequest();
        if ($studentId === null) {
            $this->redirectHome();
        }

        $student = $this->model->findOneById($studentId);
        if (!$student) {
            $this->redirectHome();
        }

        $errors = [];
        $data = [];

        if ($this->isFormSubmitted()) {
            $data = $this->sanitizeForm();
            $errors = $this->validateForm($data, $studentId);

            if (empty($errors)) {
                $this->model->updateStudent($studentId, $data);
                $this->redirectHome();
            }
        }

        require __DIR__ . '/../views/students/form.php';
    }

    public function delete(): void
    {
        $studentId = $this->getIdFromRequest();
        if ($studentId !== null) {
            $this->model->deleteStudent($studentId);
        }

        $this->redirectHome();
    }


    private function getIdFromRequest(): ?int
    {
        $id = (int)($_GET['id'] ?? 0);
        return $id > 0 ? $id : null;
    }

    private function isFormSubmitted(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    private function sanitizeForm(): array
    {
        return [
            'nom'           => trim($_POST['nom'] ?? ''),
            'prenom'        => trim($_POST['prenom'] ?? ''),
            'email'         => trim($_POST['email'] ?? ''),
            'note'          => $_POST['note'] ?? null,
            'matiere'       => trim($_POST['matiere'] ?? ''),
            'appreciation'  => $_POST['appreciation'] ?? 'Assez bien',
        ];
    }

    private function validateForm(array $data, ?int $ignoreId = null): array
    {
        $errors = [];

        if (mb_strlen($data['nom']) < 2) {
            $errors[] = 'Nom trop court';
        }

        if (mb_strlen($data['prenom']) < 2) {
            $errors[] = 'Prénom trop court';
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Adresse email invalide';
        }

        if (!$this->model->isEmailUnique($data['email'], $ignoreId)) {
            $errors[] = 'Cette adresse email existe déjà';
        }

        if ($data['matiere'] === '') {
            $errors[] = 'La matière est obligatoire';
        }

        if ($data['note'] !== null && ($data['note'] < 0 || $data['note'] > 20)) {
            $errors[] = 'La note doit être comprise entre 0 et 20';
        }

        return $errors;
    }

    private function redirectHome(): void
    {
        header('Location: index.php');
        exit;
    }
}
