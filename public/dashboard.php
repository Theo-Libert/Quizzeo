<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/classes/Database.php';

$db = new Database();
$pdo = $db->getConnection();

if (!isset($_SESSION['id_utilisateur']) || !isset($_SESSION['role'])) {
    header('Location: compte/login.php');
    exit();
}

require_once __DIR__ . '/../app/templates/header.php';

switch ($_SESSION['role']) {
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
