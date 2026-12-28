<?php
namespace App\Core;

class Validateur
{
    private array $erreurs = [];
    public function erreurs(): array {
        return $this->erreurs;
    }

    private function estVide(mixed $valeur): bool {
        return $valeur === false || trim((string) $valeur) === '';
    }

    public function ajouterErreur(string $message): void {
        $this->erreurs[] = $message;
    }
    public function obligatoire(mixed $valeur, string $message): bool {
        $valide = !$this->estVide($valeur);
        
        if (!$valide) {
            $this->erreurs[] = $message;
        }

        return $valide;
    }

    public function email(mixed $valeur, string $message): bool {
        if ($this->estVide($valeur)) {
            return true;
        }

        $valide = is_string($valeur) && filter_var(trim($valeur), FILTER_VALIDATE_EMAIL) !== false;

        if (!$valide) {
            $this->erreurs[] = $message;
        }

        return $valide;
    }

    public function date(mixed $valeur, string $message): bool {
        if ($this->estVide($valeur)) {
            return true;
        }

        $date = is_string($valeur) ? trim($valeur) : '';
        $objetDate = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);

        $valide = $objetDate !== false && $objetDate->format('Y-m-d') === $date;

        if (!$valide) {
            $this->erreurs[] = $message;
        }

        return $valide;
    }
}