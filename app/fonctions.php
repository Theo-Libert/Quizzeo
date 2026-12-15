<?php
session_start();
require_once __DIR__ . '/../config.php';

function e(string $texteHtml): string {
    return htmlspecialchars($texteHtml, ENT_QUOTES, 'UTF-8');
}