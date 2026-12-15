<?php
session_start();
require_once __DIR__ . '/../config.php';

function e(string $texteHtml): string {
    return htmlspecialchars($texteHtml, ENT_QUOTES, 'UTF-8');
}

spl_autoload_register(function (string $classe) {
    $fichier = __DIR__ . '/../classes/' . $classe . '.php';
    if (is_file($fichier)) {
        require_once $fichier;
    }
});