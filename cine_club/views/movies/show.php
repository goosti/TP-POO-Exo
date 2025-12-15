<?php
$title = "Détails du film";
ob_start();
?>

<h1>Détails du film</h1>

<p><strong>Titre :</strong> <?= htmlspecialchars($film['titre']) ?></p>
<p><strong>Réalisateur :</strong> <?= htmlspecialchars($film['realisateur']) ?></p>
<p><strong>Année :</strong> <?= $film['annee'] ?></p>
<p><strong>Catégorie :</strong> <span class="badge badge-genre-<?= strtolower(str_replace([' ','-'],'',$film['categorie'] ?? $film['genre'] ?? '')) ?>"><?= htmlspecialchars($film['categorie'] ?? $film['genre'] ?? '') ?></span></p>
<p><strong>Note :</strong> <?= $film['note'] !== null ? $film['note'] : '-' ?>/10</p>
<p><strong>Durée :</strong> <?= $film['duree'] !== null ? $film['duree'].' min' : '-' ?></p>
<p><strong>Ajouté le :</strong> <?= date('d/m/Y à H:i', strtotime($film['created_at'] ?? '')) ?></p>

<div class="detail-actions">
    <a href="index.php?action=modifier&id=<?= $film['id'] ?>" class="btn btn-warning"><i class="fas fa-edit"></i> Modifier</a>
    <a href="index.php?action=supprimer&id=<?= $film['id'] ?>" class="btn btn-danger" onclick="return confirm('Voulez-vous vraiment supprimer ce film ?')"><i class="fas fa-trash"></i> Supprimer</a>
    <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Retour à la liste</a>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
