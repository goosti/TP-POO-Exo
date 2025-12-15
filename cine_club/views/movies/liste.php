<?php
$title = "Liste des films";
ob_start();
?>

<h1>Ma Collection de Films</h1>
<p><a href="index.php?action=ajouter" class="btn btn-primary"><i class="fas fa-plus"></i> Ajouter un film</a></p>

<?php if(empty($films)): ?>
    <p>Aucun film trouvé</p>
<?php else: ?>
<table class="movie-table">
    <thead>
        <tr>
            <th>Titre</th>
            <th>Réalisateur</th>
            <th>Année</th>
            <th>Catégorie</th>
            <th>Note</th>
            <th>Durée</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($films as $film): ?>
        <tr>
            <td><?= htmlspecialchars($film['titre']) ?></td>
            <td><?= htmlspecialchars($film['realisateur']) ?></td>
            <td><?= $film['annee'] ?></td>
            <td><span class="badge badge-genre-<?= strtolower(str_replace([' ','-'],'',$film['categorie'] ?? $film['genre'] ?? '')) ?>"><?= htmlspecialchars($film['categorie'] ?? $film['genre'] ?? '') ?></span></td>
            <td><?= $film['note'] !== null ? $film['note'] : '-' ?>/10</td>
            <td><?= $film['duree'] !== null ? $film['duree'].' min' : '-' ?></td>
            <td class="actions">
                <a href="index.php?action=detail&id=<?= $film['id'] ?>" class="btn btn-small btn-info"><i class="fas fa-eye"></i></a>
                <a href="index.php?action=modifier&id=<?= $film['id'] ?>" class="btn btn-small btn-warning"><i class="fas fa-edit"></i></a>
                <a href="index.php?action=supprimer&id=<?= $film['id'] ?>" class="btn btn-small btn-danger" onclick="return confirm('Voulez-vous vraiment supprimer ce film ?')"><i class="fas fa-trash"></i></a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p><strong>Nombre total de films :</strong> <?= count($films) ?> |
<strong>Note moyenne :</strong> <?= $moyenne ?>/10</p>
<?php endif; ?>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
