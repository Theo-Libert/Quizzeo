<?php
$base = '../';
require_once __DIR__ . '/../../app/fonctions/commun.php';

unset($_SESSION["utilisateur"]);

header('Location: ../index.php');
exit();
?>