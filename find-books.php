<?php require './assets/header.php' ?>

<div class="container">
    <section>
        <h1>Vyhledávání knih</h1>
        <hr>
        <h2>Údaje o knize</h2>
        <form action="find-books.php" method="POST">
            <div class="mb-3">
                <label class="form-label">Jméno autora: <input type="text" class="form-control" name="first-name" value="najdi">
                </label>
            </div>
            <div class="mbb-3">
                <label class="form-label">Příjmení autora: <input type="text" class="form-control" name="second-name" value="najdi">
                </label>
            </div>
            <div class="mb-3">
                <label class="form-label">Název knihy: <input type="text" class="form-control" name="title" value="najdi">
                </label>
            </div>
            <div class="mb-3">
                <label class="form-label">ISBN: <input type="text" class="form-control" name="isbn" value="najdi">
                </label>
            </div>
            <button type="submit" class="btn btn-primary mb-5">Najdi</button>
        </form>

    </section>
    <section>
        <?php

        require './DbConnect.php';
if($_POST){
     if (!$database) {
            die('Nelze se připojit k databazovemu serveru');
        }
        mysqli_query($database, 'SET NAMES "utf8"');
        $sql = "SELECT * FROM books WHERE INSTR(first_name, '" . addslashes($_POST['first-name']) . "') >0 OR
        INSTR(second_name, '" . addslashes($_POST['second-name']) . "') >0 OR
        INSTR(isbn, '" . addslashes($_POST['isbn']) . "') >0 OR
        INSTR(title, '" . addslashes($_POST['title']) . "')";
        if (!($result = mysqli_query(
            $database, $sql
        ))) {
            die('Nelze provést dotaz.');
        } else {
            while ($row = mysqli_fetch_array(($result))) {
                echo "<h2>" . htmlspecialchars($row['title']) . "</h2>" .
                    "<h3>Autor: " . htmlspecialchars($row['first_name']) . " " . htmlspecialchars($row['second_name']) . "</h3>" .
                    "<p><strong>ISBN:</strong> " . htmlspecialchars($row['isbn']) . "</p>" .
                    "<h4>Popis: </h4>" .
                    "<p>" . htmlspecialchars($row['description']) . "</p><hr>";
            }
            mysqli_free_result($result);
            mysqli_close($database);
        }
}
       
        ?>

    </section>
</div>

<?php require './assets/footer.php' ?>