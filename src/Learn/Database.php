<?php


namespace MyApp;

use MyApp\Helpers;

class DB
{
    public static ?\PDO $conn = null;

    public static function Database(): \PDO
    {
        if (self::$conn == null) {
            $servername = Helpers::getConfig("SERVERNAME");
            $username = Helpers::getConfig("USERNAME");
            $password = Helpers::getConfig("PASSWORD");
            $dbname = Helpers::getConfig("DBNAME");
            $connection = null;

            try {
                $connection = new \PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
                $connection->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
                // print "Database created successfully<br>";
            } catch (\PDOException $e) {
                echo $e->getMessage();
            }
            // print "New Connetion Establishing <br>";
            self::$conn = $connection;
            return self::$conn;
        } else {
            // print "New Existing Establising <br>";
            return self::$conn;
        }
    }
}
