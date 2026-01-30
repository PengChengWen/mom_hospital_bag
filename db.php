<?php
declare(strict_types=1);

function get_db(): mysqli
{
    $host = '127.0.0.1';
    $db = 'mom';
    $user = 'root';
    $pass = 'root';

    $port = 3306;
    $mysqli = new mysqli($host, $user, $pass, $db, $port);
    if ($mysqli->connect_errno) {
        http_response_code(500);
        exit('数杮库连接失败: ' . $mysqli->connect_error);
    }

    $mysqli->set_charset('utf8mb4');
    return $mysqli;
}

