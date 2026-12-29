<?php
namespace App\Core;

class Router
{
    private array $routes;

    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    public function repartir(Request $request): void
    {
        $cheminConnu = false;

        foreach ($this->routes as [$methodeRoute, $motif, $destination]) {
            if (preg_match($motif, $request->chemin(), $matches) !== 1) {
                continue;
            }
            $cheminConnu = true;

            if ($methodeRoute !== $request->methode()) {
                continue;
            }

            array_shift($matches);
            [$nomClasse, $nomMethode] = $destination;

            $controleur = new $nomClasse($request);
            $controleur->$nomMethode(...$matches);

            return;
        }

        $controleur = new Controller($request);

        if ($cheminConnu) {
            $controleur->erreur(405, 'Méthode non autorisée pour cette adresse.');
        }

        $controleur->erreur(404, 'Page introuvable.');
    }
}