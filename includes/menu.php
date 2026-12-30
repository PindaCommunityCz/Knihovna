
    <nav class="navbar">

            <div class="logo">
                KNIHOVNA
            </div>

        <!-- Toto navigacni menu je upraveny tak aby to cele zjednodusilo a prihlasenym uzivatelum se ukazovaly jine odkazy nez odhlasenym -->
        <ul class="nav-links">
            <li><a href="/Knihovna/index.php">Domů</a></li>
            <li><a href="/Knihovna/pages/books.php">Knihy</a></li>

            <?php if (isset($_SESSION["user_id"])): ?>
                <li><a href="/Knihovna/pages/logout.php"> Odhlásit se </a></li>  

            <?php else: ?>
                <li><a href="/Knihovna/pages/login.php">Přihlášení</a></li>

                <li><a href="/Knihovna/pages/register.php">Registrace</a></li>

            <?php endif; ?>

        </ul>

         </nav>
