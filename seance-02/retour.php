<?php
require __DIR__ . '/inc/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Méthode non autorisée');
}

$pdo = connecter();
$requete = $pdo->prepare('SELECT id, equipement_id FROM prets WHERE id = :id AND date_retour_effective IS NULL');
$requete->execute(['id' => filter_input(INPUT_POST, 'pret', FILTER_VALIDATE_INT)]);
$pret = $requete->fetch();

if (!$pret) {
    http_response_code(404);
    exit('Prêt en cours introuvable');
}

$pdo->beginTransaction();
try {
    $requete = $pdo->prepare("UPDATE prets SET date_retour_effective = date('now', 'localtime') WHERE id = :id");
    $requete->execute(['id' => $pret['id']]);

    $requete = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = :id");
    $requete->execute(['id' => $pret['equipement_id']]);
    $pdo->commit();
} catch (Throwable $exception) {
    $pdo->rollBack();
    throw $exception;
}

header('Location: detail.php?id=' . (int) $pret['equipement_id'], true, 303);
