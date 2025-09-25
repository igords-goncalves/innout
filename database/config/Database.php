<?php

class Database
{
    private static $pdo = null;

    public static function getConnection()
    {
        if (self::$pdo == null)
        {

            $realPath = realpath(dirname(__FILE__) . '/../../env.ini');
            if (!$realPath)
            {
                throw new Exception("env.ini file not found", 1);
            }

            $env = parse_ini_file($realPath);
            if ($env === false)
            {
                throw new Exception("Error while reading file.", 1);
            }

            try
            {
                $dsn = "pgsql:host={$env['host']};dbname={$env['POSTGRES_DB']}";

                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ];

                self::$pdo = new PDO(
                    $dsn,
                    $env['POSTGRES_USER'],
                    $env['POSTGRES_PASSWORD'],
                    $options
                );
            }
            catch (PDOException $e)
            {
                throw new Exception("Could not connect to database " . $e->getMessage());
            }
        }

        return self::$pdo;
    }

    public static function closeConnection()
    {
        unset(self::$pdo);
    }
}
