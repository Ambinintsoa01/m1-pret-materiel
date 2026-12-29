<?php

namespace App\Core;

class Controller
{
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    protected function vue(string $gabarit, array $donnees, string $titre): void
    {
        $fichierVue = RACINE . '/app/Views/' . $gabarit . '.php';
        if (!is_file($fichierVue)) {
            throw new \InvalidArgumentException('Vue introuvable : ' . $gabarit);
        }

        extract($donnees, EXTR_SKIP);
        ob_start();
        require $fichierVue;
        $contenu = ob_get_clean();

        require RACINE . '/app/Views/layout.php';
    }

    protected function rediriger(string $chemin, array $parametres = []): void
    {
        header('Location: ' . \url($chemin, $parametres), true, 303);
        exit;
    }

    public function erreur(int $code, string $message): void
    {
        http_response_code($code);
        $this->vue('erreur', ['message' => $message], 'Erreur');
    }
}
