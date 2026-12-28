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
        <nav class="navbar">

            <div class="logo">
                KNIHOVNA
            </div>

        <!-- Toto navigacni menu je upraveny tak aby to cele zjednodusilo a prihlasenym uzivatelum se ukazovaly jine odkazy nez odhlasenym -->
        <ul class="nav-links">
            <li><a href="index.php">Domů</a></li>
            <li><a href="pages/books.php">Knihy</a></li>

            <?php if (isset($_SESSION["user_id"])): ?>
                <li><a href="pages/logout.php"> Odhlásit se </a></li>  

            <?php else: ?>
                <li><a href="pages/login.php">Přihlášení</a></li>

                <li><a href="pages/register.php">Registrace</a></li>

            <?php endif; ?>

        </ul>

         </nav>
        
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