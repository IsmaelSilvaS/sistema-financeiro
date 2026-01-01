<?php

class Database
{
    private static $conn;

    public static function conectar()
    {
        if(!self::$conn){
            self::$conn = new PDO(
                "pgsql:host=localhost;dbname=financeiro",
                "usuario",
                "senha"
            );
            self::$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }

        return self::$conn;
    }
}