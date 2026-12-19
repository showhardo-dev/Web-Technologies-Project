<?php

function getConnection()
{
    static $connection = null;

    if ($connection === null) {
        $connection = new PDO(
            'mysql:host=localhost;dbname=animal_shelter_management_system;charset=utf8mb4',
            'root',
            '',
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
    }

    return $connection;
}
