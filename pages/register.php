<?php
    require_once __DIR__. "/../config/db.php";

    // spustí session, kde se ukládá CSRF token
    session_start();

    // pole pro chybové hlášky
    $errors = [];

    // určí výchozí hodnoty těchto polí
    $first_name = "";
    $last_name = "";
    $username = "";
    $email = "";

    // tohle určí to, že CSRF token se vygeneruje pokud ještě neexistuje
    if(empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }


    // tohle udělá to, že se request zpracuje pouze pokud je odeslán metodou post
    if($_SERVER["REQUEST_METHOD"] === "POST") {

        // tohle načte a ořízne textový vstupy 
        $first_name = trim($_POST["first_name"] ?? "");
        $last_name = trim($_POST["last_name"] ?? "");
        $username = trim($_POST["username"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $password = trim($_POST["password"] ?? "");

        // tohle zkontroluje CSRF token v čase, v podstatě jde o ochranu proti timing útokům
        if(!hash_equals(
            $_SESSION['csrf_token'],
            $_POST['csrf_token'] ?? ''
        )) {
            $errors[] = "Neplatnej požadavek. Obnov stránku.";
        }


        // tohle zkontroluje povinná pole
        if(
            $first_name === "" ||
            $last_name === ""||
            $username === "" ||
            $email === ""    ||
            $password === ""
        ) {
            $errors[] = "Vyplň všechna povinná pole.";
        }

        // tohle zkontroluje to aby lidi zadali pouze maximální požadovanou délku znaků
        if(
            mb_strlen($first_name) > 50 ||
            mb_strlen($last_name) > 50 ||
            mb_strlen($username) > 50 ||
            mb_strlen($email) > 100
        ) {
            $errors[] = "Některý údaj je příliš dlouhý.";
        }

        // tohle ověří zda se jedná o emailovou adresu
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Neplatný email.";
        }

        // tohle kontroluje délku hesla
        if(strlen($password) < 8 || strlen($password) > 72) {
            $errors[] = "Heslo musí mít 8 až 72 znaků.";
        }

        // v podsatě jde o to, že kroky spojený s databází se spustí pouze pokud prošly všechny kroky předtím 
        if(empty($errors)) {

            // tohle je jednoduchá kontrola která zkontroluje jestli už takovýto uživatel neexistuje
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

                // tohle zahashuje heslo, pro bezpečnost 
                $password_hash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // tady se vloží novej uživatel 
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
                    "password_hash" => $password_hash
            ]);
         

            // tohle zabrání tomu aby někdo formuláře spammoval 
            header("Location: register.php?success=1");
            exit;

            }   catch(PDOException $e){

                // kód porušení integrity 
                if ($e -> getCode() === "23000") {
                    $errors[] = "Uživatelské jméno nebo email už existujou.";
                } else {

                    // tohle uloží chyby na server 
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
                <li><a href="register.php">Registrace</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class= "form-container">

            <h1> Registrace </h1>

            <!-- tohle vypíše chyby -->
            <?php foreach($errors as $error): ?>
                <p class="error-message">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endforeach; ?>

            <!-- tohle nás informuje o úspěšné registraci a řekne to ať se uživatel přihlásí -->
            <?php if (isset($_GET["success"])) :?>
                <p class= "success-message">
                    Registrace proběhla úspěšně.
                    Nyní se můžeš přihlásit.
                </p>   
                
                <p>
                    <a href="login.html"> Přejít na přihlášení </a>
                </p>

            <?php endif; ?>

            <!-- registrační formulář, kterej se odešle díky metodě post -->
            <form action="register.php" method="POST">
                
                <!-- skrytej CSRF token, kterej je ověřovanej v PHP přes hash_equals -->
                <input 
                    type="hidden" 
                    name="csrf_token" 
                    value = "<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
                    >
                
                <!-- Křestní jméno -->
                <div class="form-group">
                    <label for="first_name"> Jméno </label>
                    <input 
                        type="text"
                        id="first_name"
                        name="first_name"
                        maxlength = "50"
                        value="<?= htmlspecialchars($first_name, ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>

                <!-- Příjmení  -->
                <div class="form-group">
                    <label for="last_name"> Přijmení </label>
                    <input 
                        type="text"
                        id="last_name"
                        name="last_name"
                        maxlength = "50"
                        value="<?= htmlspecialchars($last_name, ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>

                <!-- email -->
                <div class="form-group">
                    <label for="email"> Email </label>
                    <input 
                        type="email"
                        id="email"
                        name="email"
                        maxlength = "100"
                        value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>

                <!-- username -->
                <div class="form-group">
                    <label for="username"> Uživatelské Jméno </label>
                    <input 
                        type="text"
                        id="username"
                        name="username"
                        maxlength = "50"
                        value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                </div>

                <!-- heslo -->
                <div class="form-group">
                    <label for="password"> Heslo </label>
                    <input 
                        type="password"
                        id="password"
                        name="password"
                        minlength = "8"
                        required
                    >
                </div>

                <button type="submit" class="btn">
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

</body>

</html>
