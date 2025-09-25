<?php

class Database
{
    public static function getConnection()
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
            $dbconn = pg_connect(
                "
            host={$env['host']} 
            dbname={$env['POSTGRES_DB']} 
            user={$env['POSTGRES_USER']} 
            password={$env['POSTGRES_PASSWORD']}"
            );
            return $dbconn;
        }
        catch (\Throwable $th)
        {
            throw new Exception("Could not connect to database ", 1);
        }
    }
}
