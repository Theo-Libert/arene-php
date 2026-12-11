<?php

class Database
{
    private static ?PDO $pdo = null;
    public static function getConnexion(): PDO
    {
        return self::$pdo ??= new PDO(DSN, USER, PASS, OPTIONS);
    }
}