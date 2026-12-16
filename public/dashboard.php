<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$base = '';

require_once __DIR__ . '/../app/fonctions/commun.php';
require_once __DIR__ . '/../app/fonctions/dashboard.php';

$pdo = Database::getConnexion();

if (!isset($_SESSION['utilisateur'])) {
    header('Location: compte/login.php');
    exit();
}

require_once __DIR__ . '/../app/templates/header.php';

switch ($_SESSION['utilisateur']['role']) {
    case 'admin':
        require_once __DIR__ . '/../app/dashboards/admin.php';
        break;
    case 'ecole':
        require_once __DIR__ . '/../app/dashboards/ecole.php';
        break;
    case 'entreprise':
        require_once __DIR__ . '/../app/dashboards/entreprise.php';
        break;
    default:
        require_once __DIR__ . '/../app/dashboards/utilisateur.php';
        break;
}

require_once __DIR__ . '/../app/templates/footer.php';
