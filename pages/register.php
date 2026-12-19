<?php
    require_once __DIR__. "/../config/db.php";

    session_start();

    $errors = [];
    $first_name = "";
    $last_name = "";
    $username = "";
    $email = "";

    if(emtpy($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    if($SERVER["REQUEST_METHOD"] === "POST") {
        $first_name = trim($_POST["first_name"] ?? "");
        $last_name = trim($_POST["last_name"] ?? "");
        $username = trim($_POST["username"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $password = trim($_POST["password"] ?? "");

        if(!hash_equals(
            $_SESSION['csrf_token'],
            $_POST['csrf_token'] ?? ''
        )) {
            $errors[] = "Neplatnej požadavek. Obnov stránku.";
        }

        if(
            $first_name === ||
            $last_name === ||
            $username === ||
            $email === ||
            $password === ||
        ) {
            $errors[] = "Vyplň všechna povinná pole.";
        }

        if(
            mb_strlen($first_name) > 50 ||
            mb_strlen($last_name) > 50 ||
            mb_strlen($username) > 50 ||
            mb_strlen($email) > 100
        ) {
            $errors[] = "Některý údaj je příliš dlouhý.";
        }

        if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Neplatný email.";
        }

        if(strlen($password) < 8 || strlen($password) > 72) {
            $errors[] = "Heslo musí mít 8 až 72 znaků.";
        }

        if(empty($errors)) {
            $sql = "
                SELECT id
                FROM users
                WHERE username = :username
                    OR email = :email
                LIMIT 1
            ";

            $stmt = $pdo -> prepare($sql);
            $stmt -> execute([
                "username" => $username,
                "email" => $email
            ]);

            if ($stmt -> fetch()) {
                $errors[] = "Uživatelské jméno nebo email už existuje";
            } else {
                $password_hash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $sql = "
                    INSERT INTO users 
                    (first_name, last_name, username, email, password_hash)
                    VALUES
                    (:first_name, :last_name, :username, :email, :password_hash)
                ";

            
            $stmt = $pdo -> prepare($sql);

            try {
                $stmt -> execute([
                    "first_name" => $first_name,
                    "last_name" => $last_name,
                    "username" => $username,
                    "email" => $email,
                    "$password_hash" => $password_hash
            ]);


            header("Location: register.php?succes=1");
            exit;

            }   catch(PDOException $e){
                if ($e -> getCode() === "23000") {
                    $errors[] = "Uživatelské jméno nebo email už existujou.";
                } else {
                    error_log($e -> getMessage());
                    $errors[] = "Registraci se nepodařilo dokončit.";
                }
            }

            }
        }

    }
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