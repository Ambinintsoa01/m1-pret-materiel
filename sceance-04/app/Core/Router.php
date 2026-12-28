<?php

namespace App\Core;

class Router
{
    public function __construct(private array $routes)
    {
    }

    public function repartir(Request $request): void
    {
        $cheminConnu = false;
        $methodesAutorisees = [];

        foreach ($this->routes as $route) {
            [$methodeRoute, $motif, [$classeControleur, $methodeControleur]] = $route;
            if (preg_match($motif, $request->chemin(), $captures) !== 1) {
                continue;
            }

            $cheminConnu = true;
            $methodesAutorisees[] = $methodeRoute;

            if ($methodeRoute !== $request->methode()) {
                continue;
            }

            $parametres = array_map('intval', array_slice($captures, 1));

            $controleur = new $classeControleur($request);
            $controleur->$methodeControleur(...$parametres);

            return;
        }

        if ($cheminConnu) {
            header('Allow: ' . implode(', ', array_unique($methodesAutorisees)));
            (new Controller($request))->erreur(405, 'Méthode non autorisée pour cette adresse.');
            return;
        }

        (new Controller($request))->erreur(404, 'Page introuvable.');
    }
}
