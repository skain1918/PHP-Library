<?php 

require './DbConnect.php';

if (!$database){
    die('Nelze se připojit k databazovemu serveru');
}
mysqli_query($database, 'SET NAMES "utf8"');
if (!($result = mysqli_query($database, "SELECT isbn, first_name, second_name, title, description FROM books"))){
    die('Nelze provést dotaz.');
}

?>

<?php require './assets/header.php' ?>

<div class="container">
    <section>
        <h1>Všechny naše knihy</h1><hr>
<?php 
while ($row = mysqli_fetch_array(($result))){
    echo "<h2>" . htmlspecialchars($row['title']) . "</h2>" .
    "<h3>Autor: " . htmlspecialchars($row['first_name']) . " " . htmlspecialchars($row['second_name']) . "</h3>" .
    "<p><strong>ISBN:</strong> " . htmlspecialchars($row['isbn']) . "</p>" . 
    "<h4>Popis: </h4>" . 
    "<p>" . htmlspecialchars($row['description']) . "</p><hr>";

}
        mysqli_free_result($result);
        mysqli_close($database);
?>


    </section>
</div>

<?php require './assets/footer.php' ?>