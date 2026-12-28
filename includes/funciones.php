<?php

function debug($variable): string
{
    echo "<pre>";
    var_dump($variable);
    echo "</pre>";
    exit;
}

// Escapa / Sanitizar el HTML
function s($html): string
{
    $s = htmlspecialchars($html);
    return $s;
}

function isLast(string $actual, string $proximo): bool
{
    if ($actual !== $proximo) {
        return true;
    }
    return false;
}

// Funcion que revisa que el usuario este autenticado
function isAuth(): void
{
    if (!isset($_SESSION['login'])) {
        header('Location: /');
    }
}

function isAdmin() : void {
    if(!isset($_SESSION['admin'])){
        header('Location: /');
    }
}

function isDemoAccount(): bool
{
    if (!isset($_SESSION['email'])) {
        return false;
    }

    $configuredEmails = $_ENV['DEMO_EMAILS'] ?? 'admin@admin.com,correo@correo.com';
    $demoEmails = array_filter(array_map('trim', explode(',', $configuredEmails)));
    $email = strtolower(trim($_SESSION['email']));

    return in_array($email, array_map('strtolower', $demoEmails), true);
}
