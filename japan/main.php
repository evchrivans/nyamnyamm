<?php
session_start();
$isLoggedIn = isset($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Японская кухня | Ням-Ням</title>
    <link rel="stylesheet" href="stylee.css">
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="header">
        <div class="header-container">
            <div class="logo-container">
                <div class="logo">
                    <img src="../images/logo.png" alt="Ням-Ням" class="logo-img">
                </div>
                <h1>НЯМ-НЯМ</h1>
            </div>
        <nav class="nav">
            <a href="../main.php" class="nav-btn active"><span>Главная</span></a>
            <a href="main.php" class="nav-btn active"><span>Япония</span></a>
            <a href="../korea/main.php" class="nav-btn"><span>Корея</span></a>
            <a href="../chine/main.php" class="nav-btn"><span>Китай</span></a>
            <a href="../random.php" class="nav-btn random"><i class="fas fa-random"></i> <span>Случайно!</span></a>
        </nav>
        <div class="user-profile">
            <a href="<?php echo isset($_SESSION['user']) ? '../profile.php' : '../login.php'; ?>" class="profile-link">
                <i class="fas fa-user-circle"></i>
                <span>Профиль</span>
            </a>
        </div>

        </div>
    </header>
    <main class="main-cuisine">
        <section class="cuisine-header">
            <h2 class="cuisine-title">Японская кухня</h2>
            <p class="cuisine-description">
                Японская кухня - это искусство, где важна не только вкусовая гармония, но и эстетика подачи.
                Основные ингредиенты: рис, рыба, морепродукты, водоросли и сезонные овощи. Блюда отличаются
                минимальной обработкой, чтобы сохранить натуральный вкус продуктов.
            </p>
        </section>

        <div class="dishes-grid">
            <div class="dish-card">
                <div class="dish-image" style="background-image: url('../images/teriyaki-chicken-2.jpg')"></div>
                <div class="dish-content">
                    <h3 class="dish-title">Курочка Терияки</h3>
                    <div class="dish-info">
                        <span class="dish-time"><i class="far fa-clock"></i> 45 мин</span>
                        <span class="dish-difficulty"><i class="fas fa-star"></i> Средне</span>
                    </div>
                    <a href="chicken.php" class="dish-btn">перейти</a>
                </div>
            </div>

            <div class="dish-card">
                <div class="dish-image" style="background-image: url('../images/gojo.jpg')"></div>
                <div class="dish-content">
                    <h3 class="dish-title">Гедза с креветками</h3>
                    <div class="dish-info">
                        <span class="dish-time"><i class="far fa-clock"></i> 1 час</span>
                        <span class="dish-difficulty"><i class="fas fa-star"></i> Сложно</span>
                    </div>
                    <a href="gojo.php" class="dish-btn">перейти</a>
                </div>
            </div>

            <div class="dish-card">
                <div class="dish-image" style="background-image: url('../images/otbivnie.jpg')"></div>
                <div class="dish-content">
                    <h3 class="dish-title">Отбивные</h3>
                    <div class="dish-info">
                        <span class="dish-time"><i class="far fa-clock"></i> 20 мин</span>
                        <span class="dish-difficulty"><i class="fas fa-star"></i> Средне</span>
                    </div>
                    <a href="otbivnie.php" class="dish-btn">перейти</a>
                </div>
            </div>

            <div class="dish-card">
                <div class="dish-image" style="background-image: url('../images/soba.jpg')"></div>
                <div class="dish-content">
                    <h3 class="dish-title">Соба</h3>
                    <div class="dish-info">
                        <span class="dish-time"><i class="far fa-clock"></i> 25 мин</span>
                        <span class="dish-difficulty"><i class="fas fa-star"></i> Легко</span>
                    </div>
                    <a href="soba.php" class="dish-btn">перейти</a>
                </div>
            </div>

            <div class="dish-card">
                <div class="dish-image" style="background-image: url('../images/sweetrise.jpg')"></div>
                <div class="dish-content">
                    <h3 class="dish-title">Сладкий рис</h3>
                    <div class="dish-info">
                        <span class="dish-time"><i class="far fa-clock"></i> 25 мин</span>
                        <span class="dish-difficulty"><i class="fas fa-star"></i> Легко</span>
                    </div>
                    <a href="sweetrise.php" class="dish-btn">перейти</a>
                </div>
            </div>

            <div class="dish-card">
                <div class="dish-image" style="background-image: url('../images/udon.jpg')"></div>
                <div class="dish-content">
                    <h3 class="dish-title">Удон</h3>
                    <div class="dish-info">
                        <span class="dish-time"><i class="far fa-clock"></i> 25 мин</span>
                        <span class="dish-difficulty"><i class="fas fa-star"></i> Средне</span>
                    </div>
                    <a href="udon.php" class="dish-btn">перейти</a>
                </div>
            </div>

            <div class="dish-card">
                <div class="dish-image" style="background-image: url('../images/takoyaki.jpg')"></div>
                <div class="dish-content">
                    <h3 class="dish-title">Такояки</h3>
                    <div class="dish-info">
                        <span class="dish-time"><i class="far fa-clock"></i> 45 мин</span>
                        <span class="dish-difficulty"><i class="fas fa-star"></i> Сложно</span>
                    </div>
                    <a href="takoyaki.php" class="dish-btn">перейти</a>
                </div>
            </div>

            <div class="dish-card">
                <div class="dish-image" style="background-image: url('../images/okonomiyaki.jpg')"></div>
                <div class="dish-content">
                    <h3 class="dish-title">Окономияки</h3>
                    <div class="dish-info">
                        <span class="dish-time"><i class="far fa-clock"></i> 35 мин</span>
                        <span class="dish-difficulty"><i class="fas fa-star"></i> Средне</span>
                    </div>
                    <a href="okonomiyaki.php" class="dish-btn">перейти</a>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <p>© 2025 Ням-Ням | Японская кухня</p>
        </div>
    </footer>
</body>
</html>