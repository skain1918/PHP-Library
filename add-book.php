<?php require './assets/header.php' ?>

<div class="container">
    <section>
        <h1>Přídání knihy do knihovny</h1>
        <hr>
        <h2>Údaje o knize</h2>
        <form action="add.php" method="POST">
            <div class="mb-3">
                <label class="form-label">Jméno autora: <input type="text" class="form-control" name="first-name" placeholder="jméno" required>
                </label>
            </div>
            <div class="mb-3">
                <label class="form-label">Příjmení autora: <input type="text" class="form-control" name="second-name" placeholder="příjmení" required>
                </label>
            </div>
            <div class="mb-3">
                <label class="form-label">Název knihy: <input type="text" class="form-control" name="title" placeholder="název" required>
                </label>
            </div>
            <div class="mb-3">
                <label class="form-label">ISBN: <input type="text" class="form-control" name="isbn" placeholder="isbn" required>
                </label>
            </div>
            <div class="mb-3">
                <label class="form-label">Popis knihy: <textarea name="desription" class="form-control" placeholder="Popis:" rows="10" cols="40"></textarea>
                </label>
            </div>
            <button type="submit" class="btn btn-primary mb-5">Vložit do knihovny</button>
        </form>


    </section>
</div>

<?php require './assets/footer.php' ?>