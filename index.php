<?php

session_start();

?>


<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Knihovna</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
 
        <?php require_once __DIR__ . "/includes/menu.php"; ?>
 
    </header>

    <main>
        <section class="hero">

        
            <!-- Hlavni ucel tohoto kodu je aby se prihlaseny citil, ze je aplikace vice personalizovana a zaroven, aby jsem momentalne zjistil zda funguje prihlseni. -->
        
            <?php if (isset($_SESSION["user_id"])): ?>

                <h1>
                    Vítej zpátky,
                    <?= htmlspecialchars($_SESSION["first_name"], ENT_QUOTES, 'UTF-8') ?>!
                </h1>

            <?php else: ?>

                <h1> Vítejte v online knihovně </h1>

            <?php endif; ?>

            <p>
                Hlavní funkce jsou vyhledávání knih,
                sledování výpůjček,
                a objevování nových autorů.
            </p>

            <a href="pages/books.php" class="btn">
                Prohlédnout knihy
            </a>

        </section>

    </main>

    <footer>

        <p>
            Maturitní projekt | Online Knihovna
        </p>

    </footer>

       
</body>
</html>