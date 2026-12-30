<?php
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat): string
{
    $classes = [
        'Disponible' => 'success',
        'Prêté' => 'warning',
        'En panne' => 'danger',
    ];

    return $classes[$etat] ?? 'secondary';
}

function url(string $chemin, array $parametres = []): string
{
    if ($parametres === []) {
        return $chemin;
    }

    return $chemin . '?' . http_build_query($parametres);
}

function afficher(string $gabarit, array $donnees, string $titre): void
{
    \Flight::render($gabarit, $donnees, 'contenu');
    \Flight::render('layout', ['titre' => $titre]);
}

function flash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function lire_flash(): ?string
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return is_string($message) ? $message : null;
}

function erreur(int $code, string $message): void
{
    \Flight::render('erreur', ['message' => $message], 'contenu');
    \Flight::render('layout', ['titre' => 'Erreur'], 'pageErreur');
    $page = \Flight::view()->get('pageErreur');
    if (!is_string($page)) {
        throw new RuntimeException('Impossible de générer la page d’erreur.');
    }

    \Flight::halt($code, $page);
}

function chemin_courant(): string
{
    $chemin = parse_url(\Flight::request()->url, PHP_URL_PATH);
    $chemin = is_string($chemin) && $chemin !== '' ? $chemin : '/';

    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}
