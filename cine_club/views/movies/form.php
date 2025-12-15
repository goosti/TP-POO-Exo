<?php
$title = isset($film) ? "Modifier un film" : "Ajouter un film";
ob_start();
?>

<h1><?= $title ?></h1>

<?php if(!empty($erreurs)): ?>
    <div class="error-message">
        <?php foreach($erreurs as $erreur): ?>
            <p><?= htmlspecialchars($erreur) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST">
    <div class="form-group">
        <label>Titre</label>
        <input type="text" name="titre" value="<?= htmlspecialchars($film['titre'] ?? '') ?>" required maxlength="200">
    </div>
    <div class="form-group">
        <label>Réalisateur</label>
        <input type="text" name="realisateur" value="<?= htmlspecialchars($film['realisateur'] ?? '') ?>" required maxlength="150">
    </div>
    <div class="form-group">
        <label>Année</label>
        <input type="number" name="annee" value="<?= $film['annee'] ?? '' ?>" required min="1888" max="<?= date('Y')+2 ?>">
    </div>
    <div class="form-group">
        <label>Catégorie</label>
        <select name="genre" required>
            <option value="">-- Sélectionner une catégorie --</option>
            <?php
            $categories = ['Action','Comédie','Drame','Science-Fiction','Horreur','Thriller','Romance','Documentaire'];
            foreach($categories as $c):
                $selected = ($film['categorie'] ?? ($film['genre'] ?? '')) === $c ? 'selected' : '';
            ?>
            <option value="<?= $c ?>" <?= $selected ?>><?= $c ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label>Note (0-10)</label>
        <input type="number" step="0.1" min="0" max="10" name="note" value="<?= $film['note'] ?? '' ?>">
    </div>
    <div class="form-group">
        <label>Durée (minutes)</label>
        <input type="number" min="1" name="duree" value="<?= $film['duree'] ?? '' ?>">
    </div>
    <button type="submit" class="btn btn-primary"><?= isset($film) ? "Modifier" : "Ajouter" ?></button>
    <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Annuler</a>
</form>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
