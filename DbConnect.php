<?php

    $server = 'localhost';
    $dbname = 'library';
    $user = 'root';
    $pass = '';


    if (!($con = mysqli_connect($server, $user, $pass, $dbname))) {
        die('Nelze se pripojit k databazovemu serveru.');
    }
