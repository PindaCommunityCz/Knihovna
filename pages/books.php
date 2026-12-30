<?php

session_start();

// načte připojení ze sdílenýho souboru
require_once __DIR__. "/../config/db.php";

// díky tomuto přečte search parametr z url a ořízne bílé znaky na začátku a konci
$search = trim($_GET['search'] ?? '');


// tohle spojí knihy z sql s jejich autory, zároveň už by to mělo i brát v potaz to jestli jsou půjčené nebo jsou volné
$sql = "
    SELECT
        books.*,
        authors.first_name,
        authors.last_name

        CASE
            WHEN EXISTS (
                SELECT 1
                FROM loans
                WHERE loans.book_id = books.id
                    AND loans.return_date IS NULL
                    AND loans. status IN ('BORROWED', 'OVERDUE') 
            )
            THEN 'BORROWED'
            ELSE 'AVAILABLE'
        END AS availability

    FROM books

    JOIN authors
        ON books.author_id = authors.id 
";



if($search !== ''){

    // když uživatel začne něco hledat rozšíří se to o podmínku like
    $sql .= "
        WHERE books.title LIKE :search
            OR authors.first_name LIKE :search_first
            OR authors.last_name LIKE :search_last
    ";

    // tohle jednoduše připraví dotaz
    $stmt = $pdo -> prepare($sql);

    // tohle umožní hledat i pouze podle kouksů text který zadáme
    $value = "%" . $search . "%";

    // tohle spustí dotaz a dosadí to hodnoty do paramterů které chceme hledat
    $stmt -> execute ([
        'search' => $value,
        'search_first' => $value,
        'search_last' => $value
    ]);

}   else {

    // tohle nám udělá to že bez hledaného výrazu to prostě vyhledá všechno
    $stmt = $pdo -> query($sql);
}

// tohle vrátí pole knih
$books = $stmt -> fetchALL(PDO::FETCH_ASSOC);

?>


<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Knihy | Knihovna</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <header>
 
        <?php require_once __DIR__ . "/../includes/menu.php"; ?>
 
    </header>

    <main>

        <h1 class="page-title">Seznam knih</h1>

        <!--  formulár díky tomuto odešle dotaz přes URL na stránku books PHP,
            jinak jde o textové pole pro zadání výrazu            
        -->
        <form class="search-box" method="GET" action="books.php">
            <input
                type="text"
                name="search"
                placeholder="Vyhledat knihu"
                value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
            >    

        <button type="submit">
            Hledat
        </button>    

        </form>

        <section class="books-container">

            <!-- tohle udělá to, že pokud pole books nemá zádné záznamny zobrazí prázdnou kartu -->
            <?php if (empty($books)): ?>

                <p>
                    Nebyly nalezeny žádné Knihy
                </p>

            <?php else: ?>

                <!-- projde všechny knihy z databáze a vykreslí jejich karty -->
                <?php foreach ($books as $book): ?>

                    <div class="book-card">
                        <h2>
                            <?= htmlspecialchars($book['title']) ?>
                        </h2>

                        <p>
                            <?= htmlspecialchars($book['first_name']) ?>
                            <?= htmlspecialchars($book['last_name']) ?>
                        </p>

                        <p>
                            Rok vydání:
                            <?= htmlspecialchars((string) $book['publication_year']) ?>
                        </p>

                        <?php if ($book["availability"] === "AVAILABLE"): ?>

                            <p class = "book-available">
                                Dustupná
                            </p>

                        <?php else: ?>

                            <p class = "book-borrowed">
                                Půjčená
                            </p>

                        <? php endif; ?>


                        <button type="button">
                            Detail
                        </button>
                    </div>
        
                <?php endforeach; ?>

            <?php endif; ?>

        </section>

    </main>

    <footer>

    <p>
        Maturitní projekt | Online knihovna
    </p>

    </footer>

</body>
</html>

