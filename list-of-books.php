<?php 
header("Access-Control-Allow-Origin: *"); //umoznuje (Cross-Origin Resource Sharing) skript může být volán z jakékoli jiné domény ve webovém prohlížeči
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE"); //specifikace povolenych http metod
header('Content-Type: application/json; charset=utf8');

require './DbConnect.php';
$connection = new DbConnect();
$database = $connection->connect();


if (!$database){
    die('Nelze se připojit k databazovemu serveru');
}
mysqli_query($database, 'SET NAMES "utf"');
if (!($result = mysqli_query($database, "SELECT isbn, first_name, second_name, title, description FROM books"))){
    die('Nelze provést dotaz.');
}

$sql = "SELECT * FROM books";
$stmt = $database->prepare($sql);
$stmt->execute();
$books=$stmt->fetchAll(PDO::FETCH_ASSOC);

var_dump($books);

?>

<?php require './assets/header.php' ?>

<div class="container">
    <section>
<?php 
while ($row = mysqli_fetch_array(($result))){
    echo "<h1>" . htmlspecialchars($row['Title']) . "</h1>" .
    "<h2>Autor: " . htmlspecialchars($row['first_name']) . " " . htmlspecialchars($row['second_name']) . "</h2>" .
    "<p><strong>ISBN:</strong> " . htmlspecialchars($row['isbn']) . "</p>" . 
    "<h4>Popis: </h4>" . 
    "<p>" . htmlspecialchars($row['description']) . "</p>";

}
?>


    </section>
</div>

<?php require './assets/footer.php' ?>