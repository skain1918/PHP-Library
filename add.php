<?php

require './DbConnect.php';

if (!$database) {
    die('Nelze se připojit k databazovemu serveru');
}
mysqli_query($database, 'SET NAMES "utf8"');
var_dump($_POST);
if (mysqli_query(
    $database,
    "INSERT INTO books(isbn, first_name, second_name, title, description) VALUES('" .
        addslashes($_POST['isbn']) . "', '" .
        addslashes($_POST['first-name']) . "', '" .
        addslashes($_POST['second-name']) . "', '" .
        addslashes($_POST['title']) . "', '" .
        addslashes($_POST['desription']) . "')"
)) {
    require './assets/url.php';
    redirectUrl('/projects/PHP_exercise/list-of-books.php');
} else {
    echo "NELZE PROVEST DOTAZ. " . mysqli_error($database);
}
mysqli_close($database);
