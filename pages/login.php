<?php
    require_once __DIR__. "/../config/db.php";

    session_start();

    $errors = [];

    $email = "";

    // tohle vytvori ochranny token
    if(empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
 
    // tohle jakoby zpracuje formular
    if($_SERVER["REQUEST_METHOD"] === "POST") {

        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";

        if(
            !is_string($_POST["csrf_token"] ?? null) ||
            !hash_equals(
                $_SESSION["csrf_token"],
                $_POST["csrf_token"]
            )
        ) {
            $errors[] = "Neplatny pozadavek, musis obnovit stranku.";
        }

    // tohle by melo kontrolovat povinna pole
    if($email === "" || $password === "") {
        $errors[] = "Musis vyplnit email a heslo.";
    }

    // tohle kontroluje format emailu
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Mas neplatny email.";
    }

    // tohle se vlastne spusti jen pokud nejsou zadne chyby
    if(empty($errors)){

        // tohle najde uzivatele
        $sql =  "
            SELECT id, first_name, email, password_hash, role
            FROM users
            WHERE email = :email
            LIMIT 1
        ";

        $stmt = $pdo -> prepare($sql);

        $stmt -> execute([
            "email" => $email
        ]);

        $user = $stmt -> fetch(PDO::FETCH_ASSOC);

        // tohle overi heslo
        if(
            $user &&
            password_verify($password, $user["password_hash"])
        ) {

            // Tohle brani pred zneuitim puvodniho session idcka
            session_regenerate_id(true);

            // tohle ulozi prihlaseneho uzivatele
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["first_name"] = $user["first_name"];
            $_SESSION["role"] = $user["role"];

            // tohle uzivatele presmeruje na hlavni stranku 
            header("Location: ../index.php");
            exit;
        } else {

            $errors[] = "Nespravnej  email nebo heslo.";

        }

    }

    }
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
                <li><a href="../index.php">Domů</a></li>
                <li><a href="books.php">Knihy</a></li>
                <li><a href="login.php">Přihlášení</a></li>
                <li><a href="register.php">Registrace</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="form-container">
            <h1> Přihlášení </h1>
            
            <?php foreach ($errors as $error): ?>

                <p class="error-message">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </p>

            <?php endforeach; ?>

            <form action = "login.php" method= "POST">
                
                <input 
                    type = "hidden"
                    name = "csrf_token"
                    value = "<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
                    >
                
                <div class="form-group">
                    <label for="email"> Email </label>
                    <input 
                        type="email"
                        id="email"
                        name="email"
                        value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password"> Heslo </label>
                    <input 
                        type="password"
                        id="password"
                        name="password"
                        required
                    >
                </div>

                <button type="submit" class="btn">
                    Přihlásit
                </button>
                    
                <p class= "form-link">
                    Nemáš účet? Skoč se zaregistrovat, stačí ti kliknout na tento odkaz:
                    <a href="register.php"> Zaregistruj se </a>
                </p>

            </form>

        </div>

    </main>

    <footer>

        <p>
            Maturitní projekt | Online Knihovna
        </p>

    </footer>