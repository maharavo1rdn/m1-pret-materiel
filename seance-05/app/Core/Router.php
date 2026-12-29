<?php

namespace App\Core;

class Router
{
    private array $routes;
    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }
    public function routes(): array
    {
        return $this->routes;
    }
    private function construire_motif(string $route): string
    {
        $motif = preg_replace('#\{[a-zA-Z_][a-zA-Z0-9_]*\}#', '(\d+)', $route);
        return '#^' . $motif . '$#';
    }
    public function repartir(Request $request): void
    {
        $path_connu = false;

        foreach ($this->routes() as [$method_route, $route, $classe, $methode]) {
            $motif = $this->construire_motif($route);
            if (preg_match($motif, $request->chemin(), $trouve) !== 1) {
                continue;
            }
            $path_connu = true;

            if ($method_route !== $request->methode()) {
                continue;
            }

            array_shift($trouve);
            $args = array_map('intval', $trouve);

            $controller = new $classe($request);

            $controller->$methode(...$args);
            return;
        }

        if ($path_connu) {
            Controller::erreur(405, 'Méthode non autorisée pour cette adresse.');
        }
        Controller::erreur(404, 'Page introuvable.');
    }
}
