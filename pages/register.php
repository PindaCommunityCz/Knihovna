<?php
    require_once __DIR__. "/../config/db.php";
    session_start();
    $errors= [];

?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrace | Knihovna</title>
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
        <div class="form-container">
            <h1>Registrace</h1>

            <form>
                <div class="form-group">
                    <label> Jméno: </label>
                    <input type="text">
                </div>

                <div class="form-group">
                    <label> Příjmení: </label>
                    <input type="text">
                </div>

                <div class="form-group">
                    <label> Email: </label>
                    <input type="email">
                </div>

                <div class="form-group">
                    <label> Uživatelské jméno: </label>
                    <input type="text">
                </div>

                <div class="form-group">
                    <label> Heslo: </label>
                    <input type="password">
                </div>

                <button class="btn">
                    Registrovat
                </button>
            </form>
        </div>
    </main>

    <footer>

        <p>
            Maturitní projekt | Online Knihovna
        </p>

    </footer>