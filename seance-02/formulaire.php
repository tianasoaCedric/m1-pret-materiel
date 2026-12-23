<?php
require __DIR__ . '/inc/db.php';

// Vrai si la date existe et respecte le format AAAA-MM-JJ
function dateValide(string $date): bool
{
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d !== false && $d->format('Y-m-d') === $date;
}

$pdo = connecter();
$erreurs = [];
$saisie = [
    'emprunteur'  => '',
    'email'       => '',
    'equipement'  => (string) filter_input(INPUT_GET, 'equipement', FILTER_VALIDATE_INT),
    'date_sortie' => '',
    'date_retour' => '',
    'remarques'   => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($saisie as $champ => $_) {
        $valeur = $_POST[$champ] ?? '';
        $saisie[$champ] = is_string($valeur) ? trim($valeur) : '';
    }

    if ($saisie['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (filter_var($saisie['email'], FILTER_VALIDATE_EMAIL) === false) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }

    $sortieValide = dateValide($saisie['date_sortie']);
    $retourValide = dateValide($saisie['date_retour']);
    if (!$sortieValide) {
        $erreurs[] = 'La date de sortie est obligatoire et doit être valide.';
    }
    if (!$retourValide) {
        $erreurs[] = 'La date de retour prévue est obligatoire et doit être valide.';
    }
    // Au format AAAA-MM-JJ, l'ordre alphabétique est aussi l'ordre des dates
    if ($sortieValide && $retourValide && $saisie['date_retour'] < $saisie['date_sortie']) {
        $erreurs[] = 'Le retour prévu ne peut pas précéder la sortie.';
    }

    $requete = $pdo->prepare("SELECT id FROM equipements WHERE id = :id AND etat = 'Disponible'");
    $requete->execute(['id' => $saisie['equipement']]);
    $equipementId = $requete->fetchColumn();
    if ($equipementId === false) {
        $erreurs[] = "L'équipement choisi n'est pas disponible.";
    }

    if ($erreurs === []) {
        $pdo->beginTransaction();
        try {
            // La condition sur l'état évite un double prêt si deux envois arrivent ensemble
            $requete = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :id AND etat = 'Disponible'");
            $requete->execute(['id' => $equipementId]);

            if ($requete->rowCount() === 1) {
                $requete = $pdo->prepare(
                    'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                     VALUES (:equipement, :emprunteur, :email, :sortie, :retour, :remarques)'
                );
                $requete->execute([
                    'equipement' => $equipementId,
                    'emprunteur' => $saisie['emprunteur'],
                    'email'      => $saisie['email'],
                    'sortie'     => $saisie['date_sortie'],
                    'retour'     => $saisie['date_retour'],
                    'remarques'  => $saisie['remarques'] === '' ? null : $saisie['remarques'],
                ]);
                $pdo->commit();

                header('Location: detail.php?id=' . (int) $equipementId, true, 303);
                exit;
            }

            $pdo->rollBack();
            $erreurs[] = "L'équipement choisi vient d'être prêté.";
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }
}

$disponibles = $pdo->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();

$titre = 'Nouveau prêt';
$actif = 'formulaire';
require __DIR__ . '/inc/header.php';
?>
    <h1 class="mb-4">Nouveau prêt</h1>

    <?php if ($erreurs !== []): ?>
    <div class="alert alert-danger" role="alert">
      <ul class="mb-0">
        <?php foreach ($erreurs as $erreur): ?>
        <li><?= e($erreur) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>

    <form action="formulaire.php" method="post">
      <div class="mb-3">
        <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
        <input class="form-control" type="text" id="emprunteur" name="emprunteur" value="<?= e($saisie['emprunteur']) ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label" for="email">E-mail</label>
        <input class="form-control" type="email" id="email" name="email" value="<?= e($saisie['email']) ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label" for="equipement">Équipement</label>
        <select class="form-select" id="equipement" name="equipement" required>
          <option value="">Choisir un équipement</option>
          <?php foreach ($disponibles as $eq): ?>
          <option value="<?= (int) $eq['id'] ?>"<?= (string) $eq['id'] === $saisie['equipement'] ? ' selected' : '' ?>><?= e($eq['reference']) ?> · <?= e($eq['designation']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label" for="date_sortie">Date de sortie</label>
          <input class="form-control" type="date" id="date_sortie" name="date_sortie" value="<?= e($saisie['date_sortie']) ?>" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label" for="date_retour">Retour prévu</label>
          <input class="form-control" type="date" id="date_retour" name="date_retour" value="<?= e($saisie['date_retour']) ?>" required>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label" for="remarques">Remarques</label>
        <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($saisie['remarques']) ?></textarea>
      </div>

      <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>
    </form>
<?php require __DIR__ . '/inc/footer.php'; ?>
