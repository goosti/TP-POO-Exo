<?php
$pageTitle = 'Fiche étudiant';
ob_start();

$badge = 'badge-appreciation-' . strtolower(
    str_replace(' ', '', $student['appreciation'])
);
?>

<h1><?= htmlspecialchars($pageTitle) ?></h1>

<section class="student-details">
    <dl>
        <dt>Nom</dt>
        <dd><?= htmlspecialchars($student['nom']) ?></dd>

        <dt>Prénom</dt>
        <dd><?= htmlspecialchars($student['prenom']) ?></dd>

        <dt>Email</dt>
        <dd><?= htmlspecialchars($student['email']) ?></dd>

        <dt>Matière</dt>
        <dd><?= htmlspecialchars($student['matiere']) ?></dd>

        <dt>Note</dt>
        <dd>
            <?= $student['note'] !== null
                ? htmlspecialchars((string)$student['note']) . ' / 20'
                : '<em>Non renseignée</em>' ?>
        </dd>

        <dt>Appréciation</dt>
        <dd>
            <span class="badge <?= $badge ?>">
                <?= htmlspecialchars($student['appreciation']) ?>
            </span>
        </dd>

        <?php if (!empty($student['created_at'])): ?>
            <dt>Date d’inscription</dt>
            <dd>
                <?= date(
                    'd/m/Y \à H:i',
                    strtotime($student['created_at'])
                ) ?>
            </dd>
        <?php endif; ?>
    </dl>
</section>

<nav class="actions">
    <a href="index.php" class="btn btn-secondary">
        ← Retour
    </a>

    <a
        href="index.php?action=edit&id=<?= $student['id'] ?>"
        class="btn btn-warning"
    >
        Modifier
    </a>

    <a
        href="index.php?action=delete&id=<?= $student['id'] ?>"
        class="btn btn-danger"
        onclick="return confirm('Supprimer cet étudiant ?')"
    >
        Supprimer
    </a>
</nav>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
