<?php

namespace App\Core;

class Request
{
    public function methode(): string
    {
        return $_SERVER['REQUEST_METHOD'] ?? '';
    }

    public function chemin(): string
    {
        $chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $chemin = is_string($chemin) ? $chemin : '/';

        return rtrim($chemin, '/') ?: '/';
    }

    public function get(string $cle): string
    {
        return $this->valeur($_GET[$cle] ?? '');
    }

    public function post(string $cle): string
    {
        return $this->valeur($_POST[$cle] ?? '');
    }

    private function valeur($valeur): string
    {
        return is_string($valeur) ? trim($valeur) : '';
    }
}