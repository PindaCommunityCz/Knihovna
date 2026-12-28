<?php
    require_once __DIR__. "/../config/db.php";

    session_start();

    $errors = [];

    $email = "";
 

?>








<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Přihlášení | Knihovna</title>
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
                <li><a href="register.php">Registrace</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="form-container">
            <h1> Přihlášení </h1>
            <form>

                <div class="form-group">

                    <label for="email">E-mail</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        required
                     >

                </div>

                <div class="form-group">
                    <label> Heslo: </label>
                    <input type="password">
                </div>

                <button class="btn">
                    Přihlásit
                </button>

            </form>
        </div>
    </main>

    <footer>

        <p>
            Maturitní projekt | Online Knihovna
        </p>

    </footer>