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

function vue(string $gabarit, array $donnees, string $titre): void
{
    extract($donnees, EXTR_SKIP);

    ob_start();
    require RACINE . '/templates/' . $gabarit . '.php';
    $contenu = ob_get_clean();

    require RACINE . '/templates/layout.php';
}

function rediriger(string $chemin, array $parametres = []): void
{
    header('Location: ' . url($chemin, $parametres), true, 303);
    exit;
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
    http_response_code($code);
    vue('erreur', ['message' => $message], 'Erreur');
}

function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}
