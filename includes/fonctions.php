<?php
session_start();

$erreurs = [];

if (!isset($_SESSION["personnages"])) {
    $_SESSION["personnages"] = [];
}

function e(string $texte)
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}

?>