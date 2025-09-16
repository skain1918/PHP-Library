<?php

// $server = 'localhost';
// $dbname = 'library';
// $user = 'root';
// $pass = '';
$server = 'localhost';
$dbname = 'kolonicnylibrary';
$user = 'knihovnik85';
$pass = 'Kniha123';

if (!($database = mysqli_connect($server, $user, $pass, $dbname))) {
    die('Nelze se pripojit k databazovemu serveru.');
}
