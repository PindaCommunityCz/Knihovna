<?php

require_once __DIR__. "/../config/db.php";

$sql = "
    SELECT 
        books.*,
        authors.first_name,
        authors.last_name
    FROM books
    JOIN authors
    ON books.author_id = authors.id
";

$stmt = $pdo->query($sql);
$books = $stmt->fetchALL(PDO::FETCH_ASSOC);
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
        <nav class="navbar">

            <div class="logo">
                KNIHOVNA
            </div>

            <ul class="nav-links">
                <li><a href="../index.html">Domů</a></li>
                <li><a href="books.php">Knihy</a></li>
                <li><a href="login.html">Přihlášení</a></li>
                <li><a href="register.html">Registrace</a></li>
            </ul>

        </nav>
    </header>

    <main>

        <h1 class="page-title">Seznam knih</h1>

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
                        <?= htmlspecialchars((string) $book['publication_year']) ?>
                    </p>


                    <button type="button">
                        Detail
                    </button>
                </div>
        
            <?php endforeach; ?>

        </section>

    </main>

    <footer>

    <p>
        Maturitní projekt | Online knihovna
    </p>

    </footer>

</body>
</html>

