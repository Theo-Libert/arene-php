<?php

const DSN = "mysql:host=localhost;dbname=arene;charset=utf8mb4";
const USER = 'root';
const PASS = '';


const OPTIONS = [
    // Toute erreur SQL lève une exception
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    // fetch() renvoie des tableaux associatifs
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    // Vraies requêtes préparées côté MySQL
    PDO::ATTR_EMULATE_PREPARES => false,
];
