<?php

require_once(dirname(__FILE__, 2) . '/database/config/Database.php');

Database::getConnection();

echo "Conectado!";
