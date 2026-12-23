<?php
const DB_FILE = __DIR__ . '/../data/pret.sqlite';

function connecter(): PDO
{
    $pdo = new PDO('sqlite:' . DB_FILE);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
    return $pdo;
}

// Échappe un texte avant affichage dans une page HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

// Pastille de couleur selon l'état de l'équipement
function pastille(string $etat): string
{
    $couleur = match ($etat) {
        'Disponible' => 'success',
        'Prêté'      => 'warning',
        default      => 'danger',
    };
    return '<span class="badge text-bg-' . $couleur . '">' . e($etat) . '</span>';
}

// 2026-11-12 devient 12/11/2026
function dateFr(string $date): string
{
    return date('d/m/Y', strtotime($date));
}
