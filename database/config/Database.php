<?php

class Database
{
    public static function getConnection()
    {
        $realPath = realpath(dirname(__FILE__) . '/../../env.ini');
        if (!$realPath) die("env.ini file not found");

        $env = parse_ini_file($realPath);
        if ($env === false) die("Error while reading file.");

        $dbconn = pg_connect(
            "
            host={$env['host']} 
            dbname={$env['POSTGRES_DB']} 
            user={$env['POSTGRES_USER']} 
            password={$env['POSTGRES_PASSWORD']}"
        );
        if (!$dbconn) die("Could not connect to database ");

        return $dbconn;
    }
}
