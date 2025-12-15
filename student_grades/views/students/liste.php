<?php
$pageTitle = 'Étudiants inscrits';
ob_start();
?>

<h1><?= htmlspecialchars($pageTitle) ?></h1>

<div class="toolbar">
    <a href="index.php?action=create" class="btn btn-primary">
        ➕ Nouvel étudiant
    </a>
</div>

<?php if (!$students): ?>
    <p class="empty-state">Aucun étudiant n’est actuellement enregistré.</p>
<?php else: ?>

    <?php
        $formatName = fn(array $s) =>
            htmlspecialchars($s['prenom'] . ' ' . $s['nom']);

        $badgeClass = fn(string $label) =>
            'badge-appreciation-' . strtolower(str_replace(' ', '', $label));
    ?>

    <table class="student-table">
        <thead>
            <tr>
                <th>Étudiant</th>
                <th>Contact</th>
                <th>Matière</th>
                <th>Note</th>
                <th>Évaluation</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $row): ?>
                <tr>
                    <td><?= $formatName($row) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['matiere']) ?></td>
                    <td>
                        <?= $row['note'] !== null
                            ? htmlspecialchars((string)$row['note'])
                            : '<em>—</em>' ?>
                    </td>
                    <td>
                        <span class="badge <?= $badgeClass($row['appreciation']) ?>">
                            <?= htmlspecialchars($row['appreciation']) ?>
                        </span>
                    </td>
                    <td class="actions">
                        <a
                            href="index.php?action=show&id=<?= $row['id'] ?>"
                            title="Voir"
                            class="btn btn-small btn-info"
                        >👁</a>

                        <a
                            href="index.php?action=edit&id=<?= $row['id'] ?>"
                            title="Modifier"
                            class="btn btn-small btn-warning"
                        >✏️</a>

                        <a
                            href="index.php?action=delete&id=<?= $row['id'] ?>"
                            title="Supprimer"
                            class="btn btn-small btn-danger"
                            onclick="return confirm('Confirmer la suppression ?')"
                        >🗑</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p class="average">
        <strong>Moyenne générale :</strong>
        <?= htmlspecialchars((string)$average) ?> / 20
    </p>

<?php endif; ?>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
