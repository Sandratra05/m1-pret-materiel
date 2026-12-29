<?php
namespace App\Core;

class Controller
{
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public static function vue(string $nom, array $donnees = [], string $titre = ''): void {
        $fichier = __DIR__ . '/../Views/' . $nom . '.php';

        if (!is_file($fichier)) {
            throw new \RuntimeException("Fichier introuvable : $nom");
        }

        extract($donnees, EXTR_SKIP);

        ob_start();
        require __DIR__ . '/../Views/' . $nom . '.php';
        $contenu = ob_get_clean();

        require __DIR__ . '/../Views/layout.php';
    }

    protected function rediriger(string $chemin): void
    {
        header('Location: ' . $chemin);
        exit;
    }   

    public function erreur(int $code, string $message): void
    {
        http_response_code($code);
        $this->vue('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
        exit;
    }
}