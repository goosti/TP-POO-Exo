<?php
$pageTitle = isset($student)
    ? 'Modification d’un étudiant'
    : 'Création d’un étudiant';

ob_start();
?>

<h1><?= htmlspecialchars($pageTitle) ?></h1>

<?php if ($errors ?? false): ?>
    <section class="error-message">
        <ul>
            <?php foreach ($errors as $message): ?>
                <li><?= htmlspecialchars($message) ?></li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>

<form method="post" novalidate>
    <?php
        $values = $student ?? [];
        $get = fn(string $key, $default = '') =>
            htmlspecialchars($values[$key] ?? $default);
    ?>

    <div class="form-group">
        <label for="nom">Nom</label>
        <input
            id="nom"
            name="nom"
            type="text"
            value="<?= $get('nom') ?>"
            required
        >
    </div>

    <div class="form-group">
        <label for="prenom">Prénom</label>
        <input
            id="prenom"
            name="prenom"
            type="text"
            value="<?= $get('prenom') ?>"
            required
        >
    </div>

    <div class="form-group">
        <label for="email">Adresse email</label>
        <input
            id="email"
            name="email"
            type="email"
            value="<?= $get('email') ?>"
            required
        >
    </div>

    <div class="form-group">
        <label for="matiere">Matière</label>
        <input
            id="matiere"
            name="matiere"
            type="text"
            value="<?= $get('matiere') ?>"
            required
        >
    </div>

    <div class="form-group">
        <label for="note">Note</label>
        <input
            id="note"
            name="note"
            type="number"
            min="0"
            max="20"
            step="0.01"
            value="<?= $get('note') ?>"
        >
    </div>

    <div class="form-group">
        <label for="appreciation">Appréciation</label>
        <select id="appreciation" name="appreciation">
            <?php
                $choices = [
                    'Très bien',
                    'Bien',
                    'Assez bien',
                    'Insuffisant'
                ];

                $current = $values['appreciation'] ?? 'Assez bien';
            ?>

            <?php foreach ($choices as $choice): ?>
                <option
                    value="<?= $choice ?>"
                    <?= $choice === $current ? 'selected' : '' ?>
                >
                    <?= $choice ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">
        <?= isset($student) ? 'Mettre à jour' : 'Enregistrer' ?>
    </button>
</form>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
